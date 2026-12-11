<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaEvento;
use App\Models\Cita;
use App\Models\Disponibilidad;
use App\Models\ExcepcionAgenda;
use App\Models\NotificacionSistema;
use App\Models\Paciente;
use App\Services\CitaService;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PsicologoAgendaController extends Controller
{
    public function __construct(private readonly CitaService $citaService)
    {
    }

    public function index(Request $request): View
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo) {
            abort(403, 'El usuario actual no tiene un perfil de psicólogo asociado.');
        }

        $fecha = $request->input('fecha', today()->toDateString());
        $fechaCarbon = Carbon::parse($fecha)->startOfDay();
        $diaSemana = $fechaCarbon->dayOfWeekIso; // 1=Lunes ... 7=Domingo

        $citas = Cita::with('paciente')
            ->where('psicologo_id', $psicologo->id)
            ->whereDate('fecha', $fecha)
            ->orderBy('hora_inicio')
            ->get();

        $citasActivas = $citas->whereNotIn('estado', ['cancelada', 'reprogramada']);
        $citasHistoricas = $citas->whereIn('estado', ['cancelada', 'reprogramada']);
        $citasActivasPorHora = $citasActivas->keyBy(fn($c) => substr((string) $c->hora_inicio, 0, 8));
        $citasActivasCount = $citasActivas->count();

        // Excepciones puntuales de la fecha seleccionada
        $excepcionDiaCompleto = ExcepcionAgenda::where('psicologo_id', $psicologo->id)
            ->whereDate('fecha', $fecha)
            ->whereNull('hora_inicio')
            ->first();

        $excepcionesPorHora = ExcepcionAgenda::where('psicologo_id', $psicologo->id)
            ->whereDate('fecha', $fecha)
            ->whereNotNull('hora_inicio')
            ->get()
            ->keyBy(fn($e) => substr((string) $e->hora_inicio, 0, 8));

        // Bloques configurados para ese día de la semana (1..5)
        $disponibilidades = $diaSemana <= 5
            ? Disponibilidad::where('psicologo_id', $psicologo->id)
                ->where('dia_semana', $diaSemana)
                ->where('activo', true)
                ->orderBy('hora_inicio')
                ->get()
            : collect();

        $esFechaPasada = $fechaCarbon->lt(today());
        $esHoy = $fechaCarbon->isSameDay(today());
        $horaActual = now()->format('H:i:s');

        $bloquesDelDia = [];
        $horasEnParrilla = [];

        foreach ($disponibilidades as $disp) {
            $inicio = substr((string) $disp->hora_inicio, 0, 8);
            $fin = substr((string) $disp->hora_fin, 0, 8);
            $horasEnParrilla[] = $inicio;

            $cita = $citasActivasPorHora->get($inicio);
            $excepcion = $excepcionesPorHora->get($inicio);
            $horaPasada = $esFechaPasada || ($esHoy && $inicio <= $horaActual);

            $estadoBloque = 'libre';
            if ($cita) {
                $estadoBloque = 'ocupado';
            } elseif ($excepcionDiaCompleto || $excepcion) {
                $estadoBloque = 'bloqueado';
            } elseif ($horaPasada) {
                $estadoBloque = 'pasado';
            } elseif ($citasActivasCount >= 6) {
                $estadoBloque = 'tope_alcanzado';
            }

            $bloquesDelDia[] = [
                'hora_inicio' => $inicio,
                'hora_fin' => $fin,
                'etiqueta' => substr($inicio, 0, 5) . ' - ' . substr($fin, 0, 5),
                'estado_bloque' => $estadoBloque,
                'cita' => $cita,
                'excepcion' => $excepcion ?? $excepcionDiaCompleto,
            ];
        }

        // Si hubiese alguna cita activa en un bloque deshabilitado después, igual la mostramos
        $citasFueraDePlantilla = $citasActivas->filter(
            fn($c) => !in_array(substr((string) $c->hora_inicio, 0, 8), $horasEnParrilla, true)
        );

        $pacientes = Paciente::orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        $disponibilidadFecha = $this->citaService->obtenerBloquesParaFecha($psicologo->id, $fecha);

        $notificaciones = NotificacionSistema::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        $noLeidasCount = NotificacionSistema::where('user_id', $request->user()->id)
            ->where('leida', false)
            ->count();

        return view('psicologo.agenda.index', compact(
            'psicologo',
            'fecha',
            'fechaCarbon',
            'bloquesDelDia',
            'citasFueraDePlantilla',
            'citasHistoricas',
            'citasActivasCount',
            'excepcionDiaCompleto',
            'esFechaPasada',
            'pacientes',
            'disponibilidadFecha',
            'notificaciones',
            'noLeidasCount'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo) {
            abort(403, 'Perfil de psicólogo no encontrado.');
        }

        $datos = $request->validate([
            'paciente_id' => ['required', 'integer', 'exists:pacientes,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'string'],
            'modalidad' => ['required', 'in:presencial,virtual'],
            'enlace_virtual' => ['nullable', 'url', 'max:255'],
            'motivo_consulta' => ['nullable', 'string', 'max:255'],
        ], [
            'paciente_id.required' => 'Debes seleccionar un paciente.',
            'hora_inicio.required' => 'Debes seleccionar un bloque horario libre.',
            'enlace_virtual.url' => 'El enlace virtual debe ser una URL válida (ej. https://meet.google.com/...).',
        ]);

        $paciente = Paciente::findOrFail($datos['paciente_id']);

        try {
            $cita = $this->citaService->reservar(
                $paciente,
                $psicologo->id,
                $datos['fecha'],
                $datos['hora_inicio'],
                $datos['modalidad'],
                $datos['motivo_consulta'] ?? null,
                $request->user()->id,
                $request->ip(),
                $datos['enlace_virtual'] ?? null
            );

            if ($paciente->user_id) {
                NotificacionSistema::create([
                    'user_id' => $paciente->user_id,
                    'titulo' => 'Cita programada por Psicología',
                    'mensaje' => "Se agendó tu cita para el {$cita->fecha->format('d/m/Y')} a las " . substr($cita->hora_inicio, 0, 5) . " ({$cita->modalidad}).",
                    'tipo' => 'cita',
                    'leida' => false,
                ]);
            }
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('psicologo.agenda.index', ['fecha' => $datos['fecha']])
            ->with('exito', "Cita agendada correctamente para {$paciente->nombre_completo}.");
    }

    public function confirmar(Request $request, Cita $cita): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo || $cita->psicologo_id !== $psicologo->id) {
            abort(403, 'No tienes permisos para gestionar esta cita.');
        }

        if ($cita->estado !== 'reservada') {
            return back()->with('error', 'Solo se pueden confirmar citas que están en estado reservada.');
        }

        $datos = $request->validate([
            'enlace_virtual' => ['nullable', 'url', 'max:255'],
        ]);

        DB::transaction(function () use ($cita, $datos, $request) {
            $cita->update([
                'estado' => 'confirmada',
                'enlace_virtual' => $cita->modalidad === 'virtual'
                    ? ($datos['enlace_virtual'] ?? $cita->enlace_virtual)
                    : null,
            ]);

            if ($cita->paciente->user_id) {
                NotificacionSistema::create([
                    'user_id' => $cita->paciente->user_id,
                    'titulo' => 'Cita confirmada',
                    'mensaje' => "Tu cita del {$cita->fecha->format('d/m/Y')} a las " . substr($cita->hora_inicio, 0, 5) . " ha sido confirmada.",
                    'tipo' => 'cita',
                    'leida' => false,
                ]);
            }

            AuditoriaEvento::create([
                'user_id' => $request->user()->id,
                'accion' => 'CITA_CONFIRMADA',
                'entidad' => 'Cita',
                'entidad_id' => $cita->id,
                'detalle' => "Cita confirmada para DNI {$cita->paciente->dni}.",
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('exito', 'Cita confirmada correctamente.');
    }

    public function marcarNoShow(Request $request, Cita $cita): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo || $cita->psicologo_id !== $psicologo->id) {
            abort(403, 'No tienes permisos para gestionar esta cita.');
        }

        if (!in_array($cita->estado, ['reservada', 'confirmada'], true)) {
            return back()->with('error', 'No se puede marcar inasistencia sobre una cita ya finalizada o cancelada (RN06).');
        }

        DB::transaction(function () use ($cita, $request) {
            $cita->update(['estado' => 'no_show']);

            if ($cita->paciente->user_id) {
                NotificacionSistema::create([
                    'user_id' => $cita->paciente->user_id,
                    'titulo' => 'Inasistencia registrada (No-Show)',
                    'mensaje' => "No asististe a tu cita del {$cita->fecha->format('d/m/Y')} (" . substr($cita->hora_inicio, 0, 5) . "). Si necesitas apoyo, agenda un nuevo turno.",
                    'tipo' => 'recordatorio',
                    'leida' => false,
                ]);
            }

            AuditoriaEvento::create([
                'user_id' => $request->user()->id,
                'accion' => 'CITA_NO_SHOW',
                'entidad' => 'Cita',
                'entidad_id' => $cita->id,
                'detalle' => "Inasistencia registrada para DNI {$cita->paciente->dni}.",
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('exito', 'Inasistencia (No-Show) registrada en la bitácora.');
    }

    public function cancelar(Request $request, Cita $cita): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo || $cita->psicologo_id !== $psicologo->id) {
            abort(403, 'No tienes permisos para gestionar esta cita.');
        }

        if (!in_array($cita->estado, ['reservada', 'confirmada'], true)) {
            return back()->with('error', 'Solo se pueden cancelar citas reservadas o confirmadas (RN06).');
        }

        $datos = $request->validate([
            'motivo_cancelacion' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($cita, $datos, $request) {
            $cita->update([
                'estado' => 'cancelada',
                'motivo_cancelacion' => trim($datos['motivo_cancelacion']),
            ]);

            if ($cita->paciente->user_id) {
                NotificacionSistema::create([
                    'user_id' => $cita->paciente->user_id,
                    'titulo' => 'Cita cancelada por el Área de Psicología',
                    'mensaje' => "Tu cita del {$cita->fecha->format('d/m/Y')} (" . substr($cita->hora_inicio, 0, 5) . ") fue cancelada. Motivo: " . trim($datos['motivo_cancelacion']),
                    'tipo' => 'cancelacion',
                    'leida' => false,
                ]);
            }

            AuditoriaEvento::create([
                'user_id' => $request->user()->id,
                'accion' => 'CITA_CANCELADA_PSICOLOGO',
                'entidad' => 'Cita',
                'entidad_id' => $cita->id,
                'detalle' => "Cancelación desde consultorio ({$cita->fecha->format('Y-m-d')}). Motivo: " . trim($datos['motivo_cancelacion']),
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('exito', 'Cita cancelada y horario liberado al instante (RN4).');
    }
}
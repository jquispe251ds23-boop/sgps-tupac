<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaEvento;
use App\Models\Disponibilidad;
use App\Models\ExcepcionAgenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DisponibilidadController extends Controller
{
    public const BLOQUES_PERMITIDOS = [
        '08:00:00' => '08:40:00',
        '08:40:00' => '09:20:00',
        '09:20:00' => '10:00:00',
        '10:00:00' => '10:40:00',
        '10:40:00' => '11:20:00',
        '11:20:00' => '12:00:00',
        '12:00:00' => '12:40:00',
        '12:40:00' => '13:20:00',
        '13:20:00' => '14:00:00',
    ];

    public const DIAS_SEMANA = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
    ];

    public function index(Request $request): View
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo) {
            abort(403, 'El usuario actual no tiene un perfil de psicólogo asociado.');
        }

        $disponibilidades = Disponibilidad::where('psicologo_id', $psicologo->id)
            ->where('activo', true)
            ->get()
            ->groupBy('dia_semana');

        // Estructura limpia para Alpine.js: [1 => ['08:00:00', ...], 2 => [...], ...]
        $activosPorDia = [];
        foreach (array_keys(self::DIAS_SEMANA) as $dia) {
            $activosPorDia[$dia] = $disponibilidades->get($dia, collect())
                ->pluck('hora_inicio')
                ->map(fn($hora) => substr((string) $hora, 0, 8))
                ->values()
                ->all();
        }

        $excepciones = ExcepcionAgenda::where('psicologo_id', $psicologo->id)
            ->whereDate('fecha', '>=', today())
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->get();

        return view('psicologo.disponibilidad.index', [
            'psicologo' => $psicologo,
            'diasSemana' => self::DIAS_SEMANA,
            'bloquesPermitidos' => self::BLOQUES_PERMITIDOS,
            'activosPorDia' => $activosPorDia,
            'excepciones' => $excepciones,
        ]);
    }

    public function actualizar(Request $request): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo) {
            abort(403, 'Perfil de psicólogo no encontrado.');
        }

        $bloquesInput = $request->input('bloques', []);
        if (!is_array($bloquesInput)) {
            return back()->with('error', 'Formato de horarios inválido.');
        }

        $horasValidas = array_keys(self::BLOQUES_PERMITIDOS);

        // Validación estricta de Regla de Negocio 1 (RN1) en servidor
        foreach (self::DIAS_SEMANA as $diaNum => $diaNombre) {
            $seleccionados = $bloquesInput[$diaNum] ?? [];

            if (!is_array($seleccionados)) {
                return back()->with('error', "Datos inválidos para el día {$diaNombre}.");
            }

            $seleccionados = array_values(array_unique($seleccionados));

            foreach ($seleccionados as $hora) {
                if (!in_array($hora, $horasValidas, true)) {
                    return back()->with('error', "El bloque {$hora} está fuera del rango institucional 08:00 AM - 02:30 PM (RN1).");
                }
            }

            if (count($seleccionados) > 6) {
                return back()->with('error', "El día {$diaNombre} supera el límite máximo permitido de 6 sesiones diarias (RN1).");
            }
        }

        DB::transaction(function () use ($psicologo, $bloquesInput) {
            foreach (array_keys(self::DIAS_SEMANA) as $diaNum) {
                $seleccionados = array_values(array_unique($bloquesInput[$diaNum] ?? []));

                foreach (self::BLOQUES_PERMITIDOS as $inicio => $fin) {
                    Disponibilidad::updateOrCreate(
                        [
                            'psicologo_id' => $psicologo->id,
                            'dia_semana' => $diaNum,
                            'hora_inicio' => $inicio,
                        ],
                        [
                            'hora_fin' => $fin,
                            'activo' => in_array($inicio, $seleccionados, true),
                        ]
                    );
                }
            }
        });

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'DISPONIBILIDAD_ACTUALIZADA',
            'entidad' => 'Disponibilidad',
            'entidad_id' => $psicologo->id,
            'detalle' => 'Actualización de bloques semanales de 40 min (08:00 - 14:30).',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('exito', 'Disponibilidad semanal actualizada correctamente.');
    }

    public function guardarExcepcion(Request $request): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo) {
            abort(403, 'Perfil de psicólogo no encontrado.');
        }

        $horasValidas = implode(',', array_keys(self::BLOQUES_PERMITIDOS));

        $datos = $request->validate([
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['nullable', "in:{$horasValidas}"],
            'motivo' => ['required', 'string', 'max:150'],
        ], [
            'fecha.after_or_equal' => 'No puedes registrar excepciones en fechas que ya pasaron.',
            'motivo.required' => 'Indica el motivo del bloqueo o feriado.',
        ]);

        $horaInicio = !empty($datos['hora_inicio']) ? $datos['hora_inicio'] : null;

        $existe = ExcepcionAgenda::where('psicologo_id', $psicologo->id)
            ->whereDate('fecha', $datos['fecha'])
            ->where('hora_inicio', $horaInicio)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Ya existe una excepción registrada para esa fecha y horario.');
        }

        $excepcion = ExcepcionAgenda::create([
            'psicologo_id' => $psicologo->id,
            'fecha' => $datos['fecha'],
            'hora_inicio' => $horaInicio,
            'motivo' => trim($datos['motivo']),
        ]);

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'EXCEPCION_AGENDA_CREADA',
            'entidad' => 'ExcepcionAgenda',
            'entidad_id' => $excepcion->id,
            'detalle' => "Bloqueo en fecha {$datos['fecha']} (" . ($horaInicio ? substr($horaInicio, 0, 5) : 'Todo el día') . "): {$excepcion->motivo}",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('exito', 'Excepción o feriado agregado a la agenda.');
    }

    public function eliminarExcepcion(Request $request, ExcepcionAgenda $excepcion): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo || $excepcion->psicologo_id !== $psicologo->id) {
            abort(403, 'No tienes permisos para eliminar esta excepción.');
        }

        $detalle = "Eliminación de bloqueo fecha {$excepcion->fecha->format('Y-m-d')}";
        $excepcionId = $excepcion->id;
        $excepcion->delete();

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'EXCEPCION_AGENDA_ELIMINADA',
            'entidad' => 'ExcepcionAgenda',
            'entidad_id' => $excepcionId,
            'detalle' => $detalle,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('exito', 'Excepción eliminada. El horario vuelve a estar disponible según tu configuración semanal.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Psicologo;
use App\Services\CitaService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuarioCitaController extends Controller
{
    public function __construct(private readonly CitaService $citaService)
    {
    }

    public function index(Request $request): View
    {
        $paciente = $request->user()->paciente;

        if (!$paciente) {
            abort(403, 'No tienes un perfil de paciente vinculado.');
        }

        $citas = Cita::with('psicologo')
            ->where('paciente_id', $paciente->id)
            ->orderByDesc('fecha')
            ->orderByDesc('hora_inicio')
            ->paginate(10);

        $psicologoActivo = Psicologo::where('activo', true)->first();

        return view('usuario.citas.index', compact('citas', 'paciente', 'psicologoActivo'));
    }

    public function reservar(Request $request): View
    {
        $paciente = $request->user()->paciente;

        if (!$paciente) {
            abort(403, 'No tienes un perfil de paciente vinculado.');
        }

        $psicologos = Psicologo::where('activo', true)->orderBy('apellidos')->get();
        $fechaInicial = today()->isWeekend()
            ? today()->nextWeekday()->toDateString()
            : today()->toDateString();

        return view('usuario.citas.reservar', compact('psicologos', 'paciente', 'fechaInicial'));
    }

    public function bloquesDisponibles(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'psicologo_id' => ['required', 'integer', 'exists:psicologos,id'],
            'fecha' => ['required', 'date'],
        ]);

        $resultado = $this->citaService->obtenerBloquesParaFecha(
            (int) $datos['psicologo_id'],
            $datos['fecha']
        );

        return response()->json($resultado);
    }

    public function store(Request $request): RedirectResponse
    {
        $paciente = $request->user()->paciente;

        if (!$paciente) {
            abort(403, 'No tienes un perfil de paciente vinculado.');
        }

        $datos = $request->validate([
            'psicologo_id' => ['required', 'integer', 'exists:psicologos,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'string'],
            'modalidad' => ['required', 'in:presencial,virtual'],
            'motivo_consulta' => ['nullable', 'string', 'max:255'],
        ], [
            'hora_inicio.required' => 'Debes seleccionar un bloque horario disponible.',
            'fecha.after_or_equal' => 'No puedes agendar en fechas pasadas.',
        ]);

        try {
            $this->citaService->reservar(
                $paciente,
                (int) $datos['psicologo_id'],
                $datos['fecha'],
                $datos['hora_inicio'],
                $datos['modalidad'],
                $datos['motivo_consulta'] ?? null,
                $request->user()->id,
                $request->ip()
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('citas.mias')
            ->with('exito', '¡Cita reservada correctamente! El bloque horario ha sido asegurado para ti.');
    }

    public function cancelar(Request $request, Cita $cita): RedirectResponse
    {
        $paciente = $request->user()->paciente;

        if (!$paciente || $cita->paciente_id !== $paciente->id) {
            abort(403, 'No tienes permiso para modificar esta cita.');
        }

        $datos = $request->validate([
            'motivo_cancelacion' => ['required', 'string', 'max:255'],
        ], [
            'motivo_cancelacion.required' => 'Por favor indica brevemente el motivo de la cancelación.',
        ]);

        try {
            $this->citaService->cancelar($cita, $datos['motivo_cancelacion'], $request->user()->id, $request->ip());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('exito', 'Cita cancelada. El horario se liberó en tiempo real para otros estudiantes.');
    }

    public function reprogramar(Request $request, Cita $cita): RedirectResponse
    {
        $paciente = $request->user()->paciente;

        if (!$paciente || $cita->paciente_id !== $paciente->id) {
            abort(403, 'No tienes permiso para modificar esta cita.');
        }

        $datos = $request->validate([
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'string'],
        ], [
            'hora_inicio.required' => 'Debes seleccionar un nuevo bloque disponible.',
        ]);

        try {
            $this->citaService->reprogramar(
                $cita,
                $datos['fecha'],
                $datos['hora_inicio'],
                $request->user()->id,
                $request->ip()
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('exito', 'Cita reprogramada con éxito. Se liberó el horario anterior conservando tu historial.');
    }
}
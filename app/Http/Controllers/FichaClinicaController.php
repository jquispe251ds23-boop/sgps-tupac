<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaEvento;
use App\Models\Cita;
use App\Models\FichaClinica;
use App\Models\NotificacionSistema;
use App\Models\Paciente;
use App\Models\SesionClinica;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FichaClinicaController extends Controller
{
    public function show(Request $request, Paciente $paciente): View
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo) {
            abort(403, 'El usuario actual no tiene un perfil de psicólogo asociado.');
        }

        $citaActiva = null;
        if ($request->filled('cita_id')) {
            $citaActiva = Cita::where('id', (int) $request->input('cita_id'))
                ->where('paciente_id', $paciente->id)
                ->where('psicologo_id', $psicologo->id)
                ->where('estado', 'confirmada')
                ->whereDoesntHave('sesionClinica')
                ->first();
        }

        // Recuperar o aperturar el expediente único del paciente
        $ficha = $paciente->fichaClinica;

        if (!$ficha) {
            $codigo = 'EXP-' . now()->format('Y') . '-' . str_pad((string) $paciente->id, 4, '0', STR_PAD_LEFT);

            $ficha = FichaClinica::create([
                'paciente_id' => $paciente->id,
                'codigo_expediente' => $codigo,
                'fecha_apertura' => today()->toDateString(),
                'antecedentes' => null,
                'motivo_consulta_inicial' => $citaActiva?->motivo_consulta,
                'estado' => 'activo',
            ]);

            AuditoriaEvento::create([
                'user_id' => $request->user()->id,
                'accion' => 'FICHA_CLINICA_CREADA',
                'entidad' => 'FichaClinica',
                'entidad_id' => $ficha->id,
                'detalle' => "Apertura automática de expediente {$codigo} para DNI {$paciente->dni}.",
                'ip_address' => $request->ip(),
            ]);
        }

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'FICHA_CLINICA_CONSULTADA',
            'entidad' => 'FichaClinica',
            'entidad_id' => $ficha->id,
            'detalle' => "Consulta de expediente {$ficha->codigo_expediente} (DNI {$paciente->dni}).",
            'ip_address' => $request->ip(),
        ]);

        $desde = $request->input('desde');
        $hasta = $request->input('hasta');

        $sesiones = $ficha->sesiones()
            ->with('psicologo')
            ->when($desde, fn($q) => $q->whereDate('fecha_sesion', '>=', $desde))
            ->when($hasta, fn($q) => $q->whereDate('fecha_sesion', '<=', $hasta))
            ->paginate(5)
            ->withQueryString();

        $totalSesiones = $ficha->sesiones()->count();

        return view('psicologo.fichas.show', compact(
            'paciente',
            'ficha',
            'sesiones',
            'totalSesiones',
            'citaActiva',
            'desde',
            'hasta'
        ));
    }

    public function actualizarFicha(Request $request, Paciente $paciente): RedirectResponse
    {
        $ficha = $paciente->fichaClinica;

        if (!$ficha) {
            return back()->with('error', 'No se encontró el expediente clínico.');
        }

        $datos = $request->validate([
            'antecedentes' => ['nullable', 'string', 'max:3000'],
            'motivo_consulta_inicial' => ['nullable', 'string', 'max:2000'],
            'estado' => ['required', 'in:activo,cerrado'],
        ]);

        $ficha->update([
            'antecedentes' => $datos['antecedentes'] ?? null,
            'motivo_consulta_inicial' => $datos['motivo_consulta_inicial'] ?? null,
            'estado' => $datos['estado'],
        ]);

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'FICHA_CLINICA_ACTUALIZADA',
            'entidad' => 'FichaClinica',
            'entidad_id' => $ficha->id,
            'detalle' => "Actualización de datos generales cifrados en {$ficha->codigo_expediente}.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('exito', 'Expediente actualizado y cifrado correctamente (AES-256).');
    }

    public function guardarSesion(Request $request, Paciente $paciente): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo) {
            abort(403, 'Perfil de psicólogo no encontrado.');
        }

        $datos = $request->validate([
            'cita_id' => ['nullable', 'integer', 'exists:citas,id'],
            'fecha_sesion' => ['required', 'date'],
            'modalidad' => ['required', 'in:presencial,virtual'],
            'enlace_virtual' => ['nullable', 'url', 'max:255'],
            'diagnostico' => ['required', 'string', 'max:3000'],
            'observaciones_privadas' => ['required', 'string', 'max:5000'],
            'compromisos' => ['nullable', 'string', 'max:2000'],
            'tareas_proxima_cita' => ['nullable', 'string', 'max:2000'],
        ], [
            'diagnostico.required' => 'El campo diagnóstico / impresión clínica es obligatorio.',
            'observaciones_privadas.required' => 'Las observaciones privadas de la sesión son obligatorias.',
        ]);

        $errorNegocio = null;

        DB::transaction(function () use ($datos, $paciente, $psicologo, $request, &$errorNegocio) {
            $ficha = $paciente->fichaClinica()->lockForUpdate()->firstOrFail();

            $cita = null;
            if (!empty($datos['cita_id'])) {
                $cita = Cita::where('id', (int) $datos['cita_id'])->lockForUpdate()->firstOrFail();

                if ($cita->paciente_id !== $paciente->id || $cita->psicologo_id !== $psicologo->id) {
                    $errorNegocio = 'La cita no corresponde al paciente o profesional.';
                    return;
                }

                // RN05: Solo una cita confirmada puede registrar atención (máximo 1)
                if ($cita->estado !== 'confirmada' || $cita->sesionClinica()->exists()) {
                    $errorNegocio = 'Solo se puede registrar atención sobre una cita confirmada que aún no haya sido atendida (RN05).';
                    return;
                }
            }

            $siguienteNumero = ($ficha->sesiones()->max('numero_sesion') ?? 0) + 1;

            $sesion = SesionClinica::create([
                'ficha_clinica_id' => $ficha->id,
                'cita_id' => $cita?->id,
                'psicologo_id' => $psicologo->id,
                'numero_sesion' => $siguienteNumero,
                'fecha_sesion' => $datos['fecha_sesion'],
                'modalidad' => $datos['modalidad'],
                'enlace_virtual' => $datos['modalidad'] === 'virtual' ? ($datos['enlace_virtual'] ?? null) : null,
                'diagnostico' => trim($datos['diagnostico']),
                'observaciones_privadas' => trim($datos['observaciones_privadas']),
                'compromisos' => !empty($datos['compromisos']) ? trim($datos['compromisos']) : null,
                'tareas_proxima_cita' => !empty($datos['tareas_proxima_cita']) ? trim($datos['tareas_proxima_cita']) : null,
            ]);

            if ($cita) {
                $cita->update(['estado' => 'atendida']);

                if ($paciente->user_id) {
                    NotificacionSistema::create([
                        'user_id' => $paciente->user_id,
                        'titulo' => 'Atención psicológica registrada',
                        'mensaje' => "Tu cita del {$cita->fecha->format('d/m/Y')} fue atendida correctamente. Recuerda cumplir los compromisos acordados.",
                        'tipo' => 'cita',
                        'leida' => false,
                    ]);
                }
            }

            AuditoriaEvento::create([
                'user_id' => $request->user()->id,
                'accion' => 'SESION_CLINICA_CREADA',
                'entidad' => 'SesionClinica',
                'entidad_id' => $sesion->id,
                'detalle' => "Sesión #{$siguienteNumero} registrada con cifrado AES-256 en {$ficha->codigo_expediente}.",
                'ip_address' => $request->ip(),
            ]);
        });

        if ($errorNegocio) {
            return back()->withInput()->with('error', $errorNegocio);
        }

        return redirect()
            ->route('psicologo.fichas.show', $paciente)
            ->with('exito', 'Sesión clínica cifrada con AES-256 y guardada cronológicamente.');
    }

    public function eliminarSesion(Request $request, SesionClinica $sesion): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo || $sesion->psicologo_id !== $psicologo->id) {
            abort(403, 'No tienes permisos para eliminar esta sesión.');
        }

        $pacienteId = $sesion->fichaClinica->paciente_id;
        $num = $sesion->numero_sesion;
        $sesionId = $sesion->id;
        $sesion->delete();

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'SESION_CLINICA_ELIMINADA',
            'entidad' => 'SesionClinica',
            'entidad_id' => $sesionId,
            'detalle' => "Eliminación de sesión #{$num} por administrador/psicólogo (RN07).",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('psicologo.fichas.show', $pacienteId)
            ->with('exito', "Sesión #{$num} eliminada del historial.");
    }
}
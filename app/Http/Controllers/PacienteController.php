<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarPacienteRequest;
use App\Http\Requests\GuardarPacienteRequest;
use App\Models\AuditoriaEvento;
use App\Models\Paciente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PacienteController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('buscar', ''));
        $tipo = trim((string) $request->input('tipo_paciente', ''));

        $pacientes = Paciente::query()
            ->withCount('citas')
            ->when($busqueda !== '', function ($query) use ($busqueda) {
                $query->where(function ($q) use ($busqueda) {
                    $q->where('dni', 'like', "%{$busqueda}%")
                        ->orWhere('apellidos', 'ilike', "%{$busqueda}%")
                        ->orWhere('nombres', 'ilike', "%{$busqueda}%");
                });
            })
            ->when($tipo !== '', fn($query) => $query->where('tipo_paciente', $tipo))
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(15)
            ->withQueryString();

        return view('psicologo.pacientes.index', compact('pacientes', 'busqueda', 'tipo'));
    }

    public function create(): View
    {
        return view('psicologo.pacientes.create');
    }

    public function store(GuardarPacienteRequest $request): RedirectResponse
    {
        $datos = $this->normalizarDatosPorTipo($request->validated());

        $paciente = DB::transaction(function () use ($datos, $request) {
            $creado = Paciente::create($datos);

            AuditoriaEvento::create([
                'user_id' => $request->user()->id,
                'accion' => 'PACIENTE_REGISTRADO',
                'entidad' => 'Paciente',
                'entidad_id' => $creado->id,
                'detalle' => "Registro rápido en consultorio: DNI {$creado->dni} ({$creado->tipo_paciente}).",
                'ip_address' => $request->ip(),
            ]);

            return $creado;
        });

        return redirect()
            ->route('psicologo.pacientes.index')
            ->with('exito', "Paciente {$paciente->nombre_completo} registrado correctamente.");
    }

    public function edit(Paciente $paciente): View
    {
        return view('psicologo.pacientes.edit', compact('paciente'));
    }

    public function update(ActualizarPacienteRequest $request, Paciente $paciente): RedirectResponse
    {
        $datos = $this->normalizarDatosPorTipo($request->validated());

        DB::transaction(function () use ($paciente, $datos, $request) {
            $paciente->update($datos);

            if ($paciente->user) {
                $paciente->user->update([
                    'name' => $paciente->nombre_completo,
                ]);
            }

            AuditoriaEvento::create([
                'user_id' => $request->user()->id,
                'accion' => 'PACIENTE_ACTUALIZADO',
                'entidad' => 'Paciente',
                'entidad_id' => $paciente->id,
                'detalle' => "Actualización de datos del paciente DNI {$paciente->dni}.",
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()
            ->route('psicologo.pacientes.index')
            ->with('exito', "Datos de {$paciente->nombre_completo} actualizados.");
    }

    public function destroy(Request $request, Paciente $paciente): RedirectResponse
    {
        // RF07: Solo eliminar si no tiene citas registradas ni ficha clínica activa
        if ($paciente->citas()->exists() || $paciente->fichaClinica()->exists()) {
            return back()->with('error', 'No se puede eliminar al paciente porque ya posee citas o historia clínica registrada.');
        }

        $dni = $paciente->dni;
        $id = $paciente->id;
        $paciente->delete();

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'PACIENTE_ELIMINADO',
            'entidad' => 'Paciente',
            'entidad_id' => $id,
            'detalle' => "Eliminación de paciente sin historial ni citas (DNI {$dni}).",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('psicologo.pacientes.index')
            ->with('exito', 'Paciente eliminado correctamente.');
    }

    private function normalizarDatosPorTipo(array $datos): array
    {
        $tipo = $datos['tipo_paciente'];

        $datos['nombres'] = trim($datos['nombres']);
        $datos['apellidos'] = trim($datos['apellidos']);
        $datos['correo'] = !empty($datos['correo']) ? strtolower(trim($datos['correo'])) : null;

        if ($tipo === 'estudiante_cbt') {
            $datos['carrera'] = 'CBT - Ciclo Básico Tecnológico';
            $datos['ciclo'] = 'CBT';
            $datos['parentesco_referencia'] = null;
        } elseif ($tipo === 'docente') {
            $datos['carrera'] = $datos['carrera'] ?: 'Plana Docente';
            $datos['ciclo'] = 'Docente';
            $datos['parentesco_referencia'] = null;
        } elseif ($tipo === 'familiar') {
            $datos['carrera'] = 'Familiar / Apoderado';
            $datos['ciclo'] = 'N/A';
        } else {
            $datos['parentesco_referencia'] = null;
        }

        return $datos;
    }
}
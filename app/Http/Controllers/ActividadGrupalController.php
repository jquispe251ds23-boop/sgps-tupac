<?php

namespace App\Http\Controllers;

use App\Models\ActividadGrupal;
use App\Models\AuditoriaEvento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActividadGrupalController extends Controller
{
    public function index(Request $request): View
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo) {
            abort(403, 'El usuario actual no tiene un perfil de psicólogo asociado.');
        }

        $busqueda = trim((string) $request->input('buscar', ''));
        $tipo = trim((string) $request->input('tipo_actividad', ''));
        $desde = $request->input('desde');
        $hasta = $request->input('hasta');

        $queryBase = ActividadGrupal::where('psicologo_id', $psicologo->id);

        $resumen = [
            'total_actividades' => (clone $queryBase)->count(),
            'total_asistentes' => (int) (clone $queryBase)->sum('cantidad_asistentes'),
            'charlas' => (clone $queryBase)->where('tipo_actividad', 'charla')->count(),
            'talleres' => (clone $queryBase)->where('tipo_actividad', 'taller')->count(),
            'orientaciones' => (clone $queryBase)->where('tipo_actividad', 'orientacion')->count(),
        ];

        $actividades = (clone $queryBase)
            ->when($busqueda !== '', function ($query) use ($busqueda) {
                $query->where(function ($q) use ($busqueda) {
                    $q->where('titulo', 'ilike', "%{$busqueda}%")
                        ->orWhere('carrera', 'ilike', "%{$busqueda}%");
                });
            })
            ->when($tipo !== '', fn($q) => $q->where('tipo_actividad', $tipo))
            ->when($desde, fn($q) => $q->whereDate('fecha', '>=', $desde))
            ->when($hasta, fn($q) => $q->whereDate('fecha', '<=', $hasta))
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('psicologo.grupales.index', compact(
            'actividades',
            'resumen',
            'busqueda',
            'tipo',
            'desde',
            'hasta'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo) {
            abort(403, 'Perfil de psicólogo no encontrado.');
        }

        $datos = $this->validarDatos($request);
        $datos['psicologo_id'] = $psicologo->id;

        $actividad = ActividadGrupal::create($datos);

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'ACTIVIDAD_GRUPAL_CREADA',
            'entidad' => 'ActividadGrupal',
            'entidad_id' => $actividad->id,
            'detalle' => "Registro de {$actividad->tipo_actividad}: {$actividad->titulo} ({$actividad->cantidad_asistentes} asistentes).",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('psicologo.grupales.index')
            ->with('exito', 'Actividad grupal registrada correctamente en la bitácora.');
    }

    public function update(Request $request, ActividadGrupal $actividad): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo || $actividad->psicologo_id !== $psicologo->id) {
            abort(403, 'No tienes permisos para editar esta actividad.');
        }

        $datos = $this->validarDatos($request);
        $actividad->update($datos);

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'ACTIVIDAD_GRUPAL_ACTUALIZADA',
            'entidad' => 'ActividadGrupal',
            'entidad_id' => $actividad->id,
            'detalle' => "Actualización de {$actividad->tipo_actividad}: {$actividad->titulo}.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('psicologo.grupales.index')
            ->with('exito', 'Actividad grupal actualizada.');
    }

    public function destroy(Request $request, ActividadGrupal $actividad): RedirectResponse
    {
        $psicologo = $request->user()->psicologo;

        if (!$psicologo || $actividad->psicologo_id !== $psicologo->id) {
            abort(403, 'No tienes permisos para eliminar esta actividad.');
        }

        $titulo = $actividad->titulo;
        $id = $actividad->id;
        $actividad->delete();

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'ACTIVIDAD_GRUPAL_ELIMINADA',
            'entidad' => 'ActividadGrupal',
            'entidad_id' => $id,
            'detalle' => "Eliminación de actividad grupal: {$titulo}.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('psicologo.grupales.index')
            ->with('exito', 'Actividad grupal eliminada de la bitácora.');
    }

    private function validarDatos(Request $request): array
    {
        $datos = $request->validate([
            'tipo_actividad' => ['required', 'in:charla,taller,orientacion'],
            'titulo' => ['required', 'string', 'max:150'],
            'carrera' => ['nullable', 'string', 'max:120'],
            'ciclo' => ['nullable', 'string', 'max:20'],
            'fecha' => ['required', 'date'],
            'modalidad' => ['required', 'in:presencial,virtual'],
            'enlace_virtual' => ['nullable', 'url', 'max:255'],
            'cantidad_asistentes' => ['required', 'integer', 'min:1', 'max:1000'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'resultado_observado' => ['nullable', 'string', 'max:2000'],
        ], [
            'tipo_actividad.required' => 'El tipo de actividad es obligatorio para intervenciones grupales (RN2).',
            'cantidad_asistentes.min' => 'Debe haber al menos 1 asistente.',
            'enlace_virtual.url' => 'El enlace virtual debe ser una URL válida.',
        ]);

        if ($datos['modalidad'] !== 'virtual') {
            $datos['enlace_virtual'] = null;
        }

        return $datos;
    }
}
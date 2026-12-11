<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaEvento;
use App\Models\NotificacionSistema;
use App\Models\ReporteCaso;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReporteCasoController extends Controller
{
    public function create(Request $request): View
    {
        $user = $request->user();
        $misReportes = collect();

        if ($user) {
            $misReportes = ReporteCaso::where('reportado_por_user_id', $user->id)
                ->orderByDesc('created_at')
                ->take(10)
                ->get();
        }

        return view('casos.create', compact('user', 'misReportes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre_reportante' => ['required', 'string', 'max:120'],
            'contacto_reportante' => ['nullable', 'string', 'max:50'],
            'tipo_reportante' => ['required', 'in:estudiante,docente,familiar'],
            'dni_afectado' => ['nullable', 'digits:8'],
            'nombre_afectado' => ['required', 'string', 'max:150'],
            'carrera_afectado' => ['nullable', 'string', 'max:120'],
            'celular_afectado' => ['nullable', 'digits_between:9,15'],
            'descripcion_caso' => ['required', 'string', 'max:3000'],
        ], [
            'dni_afectado.digits' => 'Si ingresas el DNI del estudiante, debe tener exactamente 8 dígitos.',
            'nombre_afectado.required' => 'Indica el nombre de la persona que necesita apoyo.',
            'descripcion_caso.required' => 'Describe brevemente la situación observada.',
        ]);

        DB::transaction(function () use ($datos, $request) {
            $reporte = ReporteCaso::create([
                'reportado_por_user_id' => $request->user()?->id,
                'nombre_reportante' => trim($datos['nombre_reportante']),
                'contacto_reportante' => !empty($datos['contacto_reportante']) ? trim($datos['contacto_reportante']) : null,
                'tipo_reportante' => $datos['tipo_reportante'],
                'dni_afectado' => $datos['dni_afectado'] ?? null,
                'nombre_afectado' => trim($datos['nombre_afectado']),
                'carrera_afectado' => !empty($datos['carrera_afectado']) ? trim($datos['carrera_afectado']) : null,
                'celular_afectado' => $datos['celular_afectado'] ?? null,
                'descripcion_caso' => trim($datos['descripcion_caso']),
                'estado' => 'pendiente',
            ]);

            $psicologos = User::where('rol', 'psicologo')->where('activo', true)->get();
            foreach ($psicologos as $psi) {
                NotificacionSistema::create([
                    'user_id' => $psi->id,
                    'titulo' => 'Nuevo caso reportado / derivado',
                    'mensaje' => "{$reporte->nombre_reportante} ({$reporte->tipo_reportante}) reportó el caso de {$reporte->nombre_afectado}.",
                    'tipo' => 'reporte_caso',
                    'leida' => false,
                ]);
            }

            AuditoriaEvento::create([
                'user_id' => $request->user()?->id,
                'accion' => 'CASO_REPORTADO',
                'entidad' => 'ReporteCaso',
                'entidad_id' => $reporte->id,
                'detalle' => "Derivación registrada por {$reporte->tipo_reportante} para {$reporte->nombre_afectado}.",
                'ip_address' => $request->ip(),
            ]);
        });

        if ($request->user()?->esPsicologo()) {
            return redirect()->route('psicologo.casos.index')
                ->with('exito', 'Caso registrado en la bandeja.');
        }

        if ($request->user()) {
            return redirect()->route('casos.create')
                ->with('exito', 'Tu reporte confidencial fue enviado al Área de Psicología. Gracias por cuidar el bienestar de nuestra comunidad.');
        }

        return redirect()->route('inicio')
            ->with('exito', 'Tu solicitud de apoyo / reporte fue enviada confidencialmente al Área de Psicología.');
    }

    public function indexPsicologo(Request $request): View
    {
        $estado = trim((string) $request->input('estado', ''));
        $busqueda = trim((string) $request->input('buscar', ''));

        $resumen = [
            'pendiente' => ReporteCaso::where('estado', 'pendiente')->count(),
            'en_revision' => ReporteCaso::where('estado', 'en_revision')->count(),
            'atendido' => ReporteCaso::where('estado', 'atendido')->count(),
            'descartado' => ReporteCaso::where('estado', 'descartado')->count(),
        ];

        $reportes = ReporteCaso::with('reportadoPor')
            ->when($estado !== '', fn($q) => $q->where('estado', $estado))
            ->when($busqueda !== '', function ($query) use ($busqueda) {
                $query->where(function ($q) use ($busqueda) {
                    $q->where('nombre_afectado', 'ilike', "%{$busqueda}%")
                        ->orWhere('dni_afectado', 'like', "%{$busqueda}%")
                        ->orWhere('nombre_reportante', 'ilike', "%{$busqueda}%");
                });
            })
            ->orderByRaw("CASE WHEN estado = 'pendiente' THEN 1 WHEN estado = 'en_revision' THEN 2 ELSE 3 END")
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('psicologo.casos.index', compact('reportes', 'resumen', 'estado', 'busqueda'));
    }

    public function actualizarPsicologo(Request $request, ReporteCaso $reporte): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'in:pendiente,en_revision,atendido,descartado'],
            'notas_psicologo' => ['nullable', 'string', 'max:3000'],
        ]);

        $reporte->update([
            'estado' => $datos['estado'],
            'notas_psicologo' => !empty($datos['notas_psicologo']) ? trim($datos['notas_psicologo']) : null,
        ]);

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'CASO_ACTUALIZADO',
            'entidad' => 'ReporteCaso',
            'entidad_id' => $reporte->id,
            'detalle' => "Caso #{$reporte->id} actualizado a estado '{$datos['estado']}' (notas cifradas AES-256).",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('exito', "Caso de {$reporte->nombre_afectado} actualizado a estado '" . str_replace('_', ' ', $datos['estado']) . "'.");
    }
}
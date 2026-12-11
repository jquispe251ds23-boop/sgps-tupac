<?php

namespace App\Http\Controllers;

use App\Models\ActividadGrupal;
use App\Models\AuditoriaEvento;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\ReporteCaso;
use App\Models\SesionClinica;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends Controller
{
    public function index(Request $request): View
    {
        [$desde, $hasta] = $this->resolverRangoFechas($request);
        $datos = $this->obtenerMetricasConsolidadas($desde, $hasta);

        return view('psicologo.reportes.index', $datos);
    }

    public function exportarPdf(Request $request): Response
    {
        [$desde, $hasta] = $this->resolverRangoFechas($request);
        $datos = $this->obtenerMetricasConsolidadas($desde, $hasta);
        $datos['psicologo'] = $request->user()->psicologo;
        $datos['generadoEn'] = now()->format('d/m/Y H:i');

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'REPORTE_PDF_EXPORTADO',
            'entidad' => 'Reporte',
            'entidad_id' => null,
            'detalle' => "Exportación de informe PDF del {$desde} al {$hasta} (sin datos sensibles).",
            'ip_address' => $request->ip(),
        ]);

        $nombreArchivo = "reporte_psicologia_{$desde}_a_{$hasta}.pdf";

        return Pdf::loadView('psicologo.reportes.pdf', $datos)
            ->setPaper('a4', 'portrait')
            ->download($nombreArchivo);
    }

    public function exportarCsv(Request $request): StreamedResponse
    {
        [$desde, $hasta] = $this->resolverRangoFechas($request);
        $datos = $this->obtenerMetricasConsolidadas($desde, $hasta);

        AuditoriaEvento::create([
            'user_id' => $request->user()->id,
            'accion' => 'REPORTE_CSV_EXPORTADO',
            'entidad' => 'Reporte',
            'entidad_id' => null,
            'detalle' => "Exportación de informe CSV/Excel del {$desde} al {$hasta}.",
            'ip_address' => $request->ip(),
        ]);

        $nombreArchivo = "reporte_psicologia_{$desde}_a_{$hasta}.csv";

        return response()->streamDownload(function () use ($datos, $desde, $hasta) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF");

            fputcsv($salida, ['I.E.S.T.P. TÚPAC AMARU - CUSCO | INFORME ESTADÍSTICO DE PSICOLOGÍA'], ';');
            fputcsv($salida, ['Periodo:', "{$desde} al {$hasta}", 'Confidencialidad:', 'Excluye diagnósticos clínicos (Ley N° 29733)'], ';');
            fputcsv($salida, [], ';');

            fputcsv($salida, ['RESUMEN OPERATIVO'], ';');
            fputcsv($salida, ['Sesiones Clínicas Realizadas', $datos['resumen']['total_sesiones']], ';');
            fputcsv($salida, ['Personas Únicas Atendidas', $datos['resumen']['personas_unicas']], ';');
            fputcsv($salida, ['Citas Totales Programadas', $datos['resumen']['total_citas']], ';');
            fputcsv($salida, ['Citas Atendidas', $datos['resumen']['citas_atendidas']], ';');
            fputcsv($salida, ['Inasistencias (No-Show)', $datos['resumen']['citas_no_show']], ';');
            fputcsv($salida, ['Citas Canceladas / Reprogramadas', $datos['resumen']['citas_canceladas']], ';');
            fputcsv($salida, ['Actividades Grupales', $datos['resumen']['total_grupales']], ';');
            fputcsv($salida, ['Asistentes en Actividades Grupales', $datos['resumen']['asistentes_grupales']], ';');
            fputcsv($salida, ['Casos Derivados / Reportados', $datos['resumen']['casos_reportados']], ';');
            fputcsv($salida, [], ';');

            fputcsv($salida, ['ATENCIONES POR PROGRAMA DE ESTUDIOS / CARRERA'], ';');
            fputcsv($salida, ['Programa / Área', 'Total Sesiones'], ';');
            foreach ($datos['porCarrera'] as $fila) {
                fputcsv($salida, [$fila->carrera, $fila->total], ';');
            }
            fputcsv($salida, [], ';');

            fputcsv($salida, ['ATENCIONES POR TIPO DE PACIENTE'], ';');
            fputcsv($salida, ['Tipo de Paciente', 'Total Sesiones'], ';');
            foreach ($datos['porTipoPaciente'] as $fila) {
                fputcsv($salida, [str_replace('_', ' ', $fila->tipo_paciente), $fila->total], ';');
            }
            fputcsv($salida, [], ';');

            fputcsv($salida, ['ACTIVIDADES GRUPALES DEL PERIODO'], ';');
            fputcsv($salida, ['Fecha', 'Tipo', 'Título', 'Programa', 'Modalidad', 'Asistentes'], ';');
            foreach ($datos['actividadesGrupales'] as $act) {
                fputcsv($salida, [
                    $act->fecha->format('d/m/Y'),
                    ucfirst($act->tipo_actividad),
                    $act->titulo,
                    $act->carrera ?? 'General',
                    ucfirst($act->modalidad),
                    $act->cantidad_asistentes,
                ], ';');
            }

            fclose($salida);
        }, $nombreArchivo, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function auditoria(Request $request): View
    {
        $accion = trim((string) $request->input('accion', ''));

        $eventos = AuditoriaEvento::with('user')
            ->when($accion !== '', fn($q) => $q->where('accion', 'ilike', "%{$accion}%"))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('psicologo.reportes.auditoria', compact('eventos', 'accion'));
    }

    private function resolverRangoFechas(Request $request): array
    {
        $desde = $request->input('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->input('hasta', now()->endOfMonth()->toDateString());

        $cDesde = Carbon::parse($desde);
        $cHasta = Carbon::parse($hasta);

        if ($cDesde->gt($cHasta)) {
            return [$cHasta->toDateString(), $cDesde->toDateString()];
        }

        return [$cDesde->toDateString(), $cHasta->toDateString()];
    }

    private function obtenerMetricasConsolidadas(string $desde, string $hasta): array
    {
        $citasQuery = Cita::whereBetween('fecha', [$desde, $hasta]);

        $totalCitas = (clone $citasQuery)->count();
        $citasAtendidas = (clone $citasQuery)->where('estado', 'atendida')->count();
        $citasNoShow = (clone $citasQuery)->where('estado', 'no_show')->count();
        $citasCanceladas = (clone $citasQuery)->whereIn('estado', ['cancelada', 'reprogramada'])->count();
        $citasPendientes = (clone $citasQuery)->whereIn('estado', ['reservada', 'confirmada'])->count();

        $denominadorAsistencia = $citasAtendidas + $citasNoShow;
        $tasaAsistencia = $denominadorAsistencia > 0
            ? round(($citasAtendidas / $denominadorAsistencia) * 100, 1)
            : 100.0;

        $maxDia = Cita::whereBetween('fecha', [$desde, $hasta])
            ->whereNotIn('estado', ['cancelada', 'reprogramada'])
            ->selectRaw('fecha, COUNT(*) as total')
            ->groupBy('fecha')
            ->orderByDesc('total')
            ->first();

        $sesionesQuery = SesionClinica::whereBetween('fecha_sesion', [$desde, $hasta]);
        $totalSesiones = (clone $sesionesQuery)->count();
        $sesionesPresenciales = (clone $sesionesQuery)->where('modalidad', 'presencial')->count();
        $sesionesVirtuales = (clone $sesionesQuery)->where('modalidad', 'virtual')->count();

        $personasUnicas = SesionClinica::query()
            ->join('fichas_clinicas', 'sesiones_clinicas.ficha_clinica_id', '=', 'fichas_clinicas.id')
            ->whereBetween('sesiones_clinicas.fecha_sesion', [$desde, $hasta])
            ->distinct('fichas_clinicas.paciente_id')
            ->count('fichas_clinicas.paciente_id');

        $porCarrera = SesionClinica::query()
            ->join('fichas_clinicas', 'sesiones_clinicas.ficha_clinica_id', '=', 'fichas_clinicas.id')
            ->join('pacientes', 'fichas_clinicas.paciente_id', '=', 'pacientes.id')
            ->whereBetween('sesiones_clinicas.fecha_sesion', [$desde, $hasta])
            ->selectRaw("COALESCE(NULLIF(pacientes.carrera, ''), 'Sin especificar') as carrera, COUNT(sesiones_clinicas.id) as total")
            ->groupByRaw("COALESCE(NULLIF(pacientes.carrera, ''), 'Sin especificar')")
            ->orderByDesc('total')
            ->get();

        $porTipoPaciente = SesionClinica::query()
            ->join('fichas_clinicas', 'sesiones_clinicas.ficha_clinica_id', '=', 'fichas_clinicas.id')
            ->join('pacientes', 'fichas_clinicas.paciente_id', '=', 'pacientes.id')
            ->whereBetween('sesiones_clinicas.fecha_sesion', [$desde, $hasta])
            ->selectRaw('pacientes.tipo_paciente, COUNT(sesiones_clinicas.id) as total')
            ->groupBy('pacientes.tipo_paciente')
            ->orderByDesc('total')
            ->get();

        $actividadesGrupales = ActividadGrupal::whereBetween('fecha', [$desde, $hasta])
            ->orderByDesc('fecha')
            ->get();

        $casosReportados = ReporteCaso::whereBetween('created_at', [
            Carbon::parse($desde)->startOfDay(),
            Carbon::parse($hasta)->endOfDay(),
        ])->count();

        $resumen = [
            'total_citas' => $totalCitas,
            'citas_atendidas' => $citasAtendidas,
            'citas_no_show' => $citasNoShow,
            'citas_canceladas' => $citasCanceladas,
            'citas_pendientes' => $citasPendientes,
            'tasa_asistencia' => $tasaAsistencia,
            'max_citas_dia' => $maxDia ? (int) $maxDia->total : 0,
            'total_sesiones' => $totalSesiones,
            'sesiones_presenciales' => $sesionesPresenciales,
            'sesiones_virtuales' => $sesionesVirtuales,
            'personas_unicas' => $personasUnicas,
            'total_grupales' => $actividadesGrupales->count(),
            'asistentes_grupales' => (int) $actividadesGrupales->sum('cantidad_asistentes'),
            'casos_reportados' => $casosReportados,
            'total_pacientes_bd' => Paciente::count(),
        ];

        return compact('desde', 'hasta', 'resumen', 'porCarrera', 'porTipoPaciente', 'actividadesGrupales');
    }
}
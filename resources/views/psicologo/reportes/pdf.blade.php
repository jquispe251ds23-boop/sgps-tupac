<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Informe Mensual de Psicología</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 20px;
        }

        .header {
            border-bottom: 2px solid #991b1b;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        .header h1 {
            font-size: 16px;
            color: #991b1b;
            margin: 0 0 4px 0;
        }

        .header p {
            margin: 2px 0;
            font-size: 10px;
            color: #475569;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            background: #f1f5f9;
            padding: 6px 10px;
            margin: 14px 0 8px 0;
            border-left: 4px solid #991b1b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background-color: #f8fafc;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }

        .grid-table td {
            width: 25%;
            text-align: center;
        }

        .kpi-num {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            display: block;
            margin-top: 4px;
        }

        .notice {
            font-size: 9px;
            color: #475569;
            background: #fefce8;
            border: 1px solid #fde047;
            padding: 8px;
            margin-top: 12px;
        }

        .footer {
            margin-top: 28px;
            text-align: center;
            font-size: 9px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>I.E.S.T.P. "TÚPAC AMARU" – CUSCO</h1>
        <p><strong>INFORME ESTADÍSTICO CONSOLIDADO · ÁREA DE PSICOLOGÍA Y TUTORÍA</strong></p>
        <p>Periodo evaluado: <strong>{{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }}</strong> al
            <strong>{{ \Carbon\Carbon::parse($hasta)->format('d/m/Y') }}</strong></p>
        <p>Responsable: Lic. {{ $psicologo?->nombre_completo ?? 'Área de Psicología' }}
            ({{ $psicologo?->numero_colegiatura ?? 'C.Ps.P.' }}) · Emitido: {{ $generadoEn }}</p>
    </div>

    <div class="section-title">1. INDICADORES PRINCIPALES DE ATENCIÓN</div>
    <table class="grid-table">
        <tr>
            <td>Sesiones Clínicas<span class="kpi-num">{{ $resumen['total_sesiones'] }}</span></td>
            <td>Personas Únicas<span class="kpi-num">{{ $resumen['personas_unicas'] }}</span></td>
            <td>Tasa de Asistencia<span class="kpi-num">{{ $resumen['tasa_asistencia'] }}%</span></td>
            <td>Asistentes Grupales<span class="kpi-num">{{ $resumen['asistentes_grupales'] }}</span></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Indicador Operativo</th>
                <th>Cantidad</th>
                <th>Indicador Operativo</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total citas programadas</td>
                <td>{{ $resumen['total_citas'] }}</td>
                <td>Sesiones presenciales / virtuales</td>
                <td>{{ $resumen['sesiones_presenciales'] }} / {{ $resumen['sesiones_virtuales'] }}</td>
            </tr>
            <tr>
                <td>Citas atendidas</td>
                <td>{{ $resumen['citas_atendidas'] }}</td>
                <td>Actividades grupales ejecutadas</td>
                <td>{{ $resumen['total_grupales'] }}</td>
            </tr>
            <tr>
                <td>Inasistencias (No-Show)</td>
                <td>{{ $resumen['citas_no_show'] }}</td>
                <td>Casos reportados / derivados</td>
                <td>{{ $resumen['casos_reportados'] }}</td>
            </tr>
            <tr>
                <td>Canceladas / Reprogramadas</td>
                <td>{{ $resumen['citas_canceladas'] }}</td>
                <td>Máx. citas en un día (Tope RN1: 6)</td>
                <td>{{ $resumen['max_citas_dia'] }} / 6</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">2. DESGLOSE POR PROGRAMA DE ESTUDIOS Y PERFIL</div>
    <table>
        <thead>
            <tr>
                <th>Programa de Estudios / Área</th>
                <th>Sesiones</th>
                <th>Perfil del Paciente</th>
                <th>Sesiones</th>
            </tr>
        </thead>
        <tbody>
            @php
                $maxFilas = max($porCarrera->count(), $porTipoPaciente->count(), 1);
            @endphp
            @for($i = 0; $i < $maxFilas; $i++)
                <tr>
                    <td>{{ $porCarrera[$i]->carrera ?? '—' }}</td>
                    <td>{{ $porCarrera[$i]->total ?? '—' }}</td>
                    <td>{{ isset($porTipoPaciente[$i]) ? strtoupper(str_replace('_', ' ', $porTipoPaciente[$i]->tipo_paciente)) : '—' }}
                    </td>
                    <td>{{ $porTipoPaciente[$i]->total ?? '—' }}</td>
                </tr>
            @endfor
        </tbody>
    </table>

    <div class="section-title">3. INTERVENCIONES GRUPALES Y PREVENTIVAS</div>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Título de la Actividad</th>
                <th>Programa</th>
                <th>Asistentes</th>
            </tr>
        </thead>
        <tbody>
            @forelse($actividadesGrupales as $act)
                <tr>
                    <td>{{ $act->fecha->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($act->tipo_actividad) }}</td>
                    <td>{{ $act->titulo }}</td>
                    <td>{{ $act->carrera ?? 'General' }}</td>
                    <td>{{ $act->cantidad_asistentes }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No se registraron actividades grupales en este periodo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="notice">
        <strong>Nota de Confidencialidad (Ley N° 29733):</strong> Este reporte administrativo consolidado omite
        deliberadamente nombres de pacientes, diagnósticos psicológicos y observaciones clínicas privadas, las cuales
        permanecen cifradas bajo algoritmo AES-256 para acceso exclusivo del profesional responsable.
    </div>

    <div class="footer">
        Generado automáticamente por el Sistema de Gestión Psicológica (SGPS) · I.E.S.T.P. "Túpac Amaru"
    </div>
</body>

</html>
@extends('layouts.app')

@section('titulo', 'Dashboard y Reportes')

@section('contenido')
    <div class="space-y-6">

        <!-- Encabezado y Exportación 1-Clic -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Dashboard Operativo y Reportes a Dirección</h1>
                <p class="text-sm text-slate-500">Consolidado estadístico anónimo (excluye diagnósticos privados según Ley
                    N° 29733).</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('psicologo.reportes.pdf', ['desde' => $desde, 'hasta' => $hasta]) }}"
                    class="bg-red-700 hover:bg-red-800 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    Exportar PDF (1-Clic)
                </a>
                <a href="{{ route('psicologo.reportes.csv', ['desde' => $desde, 'hasta' => $hasta]) }}"
                    class="bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    Exportar CSV / Excel
                </a>
                <a href="{{ route('psicologo.auditoria') }}"
                    class="bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    Bitácora de Auditoría
                </a>
            </div>
        </div>

        <!-- Filtro por Rango de Fechas -->
        <form method="GET" action="{{ route('psicologo.reportes.index') }}"
            class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-wrap items-end gap-3 text-sm">
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Desde</label>
                <input type="date" name="desde" value="{{ $desde }}" class="px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Hasta</label>
                <input type="date" name="hasta" value="{{ $hasta }}" class="px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <button type="submit"
                class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2.5 rounded-xl">
                Consultar Periodo
            </button>
            <a href="{{ route('psicologo.reportes.index') }}"
                class="px-3 py-2.5 text-xs text-slate-600 hover:text-slate-900">
                Mes Actual
            </a>
        </form>

        <!-- Tarjetas KPI Principales -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Sesiones Realizadas</p>
                <p class="text-3xl font-bold text-slate-900 mt-1">{{ $resumen['total_sesiones'] }}</p>
                <p class="text-xs text-slate-500 mt-1">
                    Presencial: {{ $resumen['sesiones_presenciales'] }} · Virtual: {{ $resumen['sesiones_virtuales'] }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Personas Únicas</p>
                <p class="text-3xl font-bold text-blue-700 mt-1">{{ $resumen['personas_unicas'] }}</p>
                <p class="text-xs text-slate-500 mt-1">Total BD: {{ $resumen['total_pacientes_bd'] }} pacientes</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Tasa de Asistencia</p>
                <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $resumen['tasa_asistencia'] }}%</p>
                <p class="text-xs text-slate-500 mt-1">
                    Atendidas: {{ $resumen['citas_atendidas'] }} · No-Show: {{ $resumen['citas_no_show'] }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Impacto Grupal</p>
                <p class="text-3xl font-bold text-purple-700 mt-1">{{ $resumen['asistentes_grupales'] }}</p>
                <p class="text-xs text-slate-500 mt-1">
                    En {{ $resumen['total_grupales'] }} actividades · {{ $resumen['casos_reportados'] }} casos derivados
                </p>
            </div>
        </div>

        <!-- Cumplimiento de Regla de Negocio RN1 + Estado de Citas -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
                <h2 class="font-bold text-slate-900 text-base border-b border-slate-100 pb-2">Estado de Citas del Periodo
                </h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-slate-600">Total
                            programadas</span><strong>{{ $resumen['total_citas'] }}</strong></div>
                    <div class="flex justify-between"><span
                            class="text-emerald-700">Atendidas</span><strong>{{ $resumen['citas_atendidas'] }}</strong>
                    </div>
                    <div class="flex justify-between"><span class="text-amber-700">Reservadas /
                            Confirmadas</span><strong>{{ $resumen['citas_pendientes'] }}</strong></div>
                    <div class="flex justify-between"><span class="text-red-700">Inasistencias
                            (No-Show)</span><strong>{{ $resumen['citas_no_show'] }}</strong></div>
                    <div class="flex justify-between"><span class="text-slate-500">Canceladas /
                            Reprogramadas</span><strong>{{ $resumen['citas_canceladas'] }}</strong></div>
                </div>
                <div class="pt-3 border-t border-slate-100 text-xs">
                    <span class="font-semibold text-slate-700">Control Tope Diario (RN1):</span>
                    <span
                        class="ml-1 px-2 py-0.5 rounded font-bold {{ $resumen['max_citas_dia'] <= 6 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                        Máximo {{ $resumen['max_citas_dia'] }} / 6 citas por día
                    </span>
                </div>
            </div>

            <!-- Gráfico de Barras por Programa de Estudios -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h2 class="font-bold text-slate-900 text-base border-b border-slate-100 pb-2">Atenciones por Programa / Área
                </h2>
                <div class="space-y-3 text-xs">
                    @forelse($porCarrera as $fila)
                        @php
                            $porcentaje = $resumen['total_sesiones'] > 0 ? round(($fila->total / $resumen['total_sesiones']) * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="font-medium text-slate-700 truncate pr-2">{{ $fila->carrera }}</span>
                                <span class="font-bold text-slate-900 whitespace-nowrap">{{ $fila->total }}
                                    ({{ $porcentaje }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2.5 rounded-full">
                                <div class="bg-red-700 h-2.5 rounded-full" style="width: {{ $porcentaje }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-400">No hay sesiones registradas en este rango.</p>
                    @endforelse
                </div>
            </div>

            <!-- Gráfico por Tipo de Paciente -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h2 class="font-bold text-slate-900 text-base border-b border-slate-100 pb-2">Atenciones por Perfil</h2>
                <div class="space-y-3 text-xs">
                    @forelse($porTipoPaciente as $fila)
                        @php
                            $porcentaje = $resumen['total_sesiones'] > 0 ? round(($fila->total / $resumen['total_sesiones']) * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between mb-1">
                                <span
                                    class="font-medium text-slate-700 uppercase">{{ str_replace('_', ' ', $fila->tipo_paciente) }}</span>
                                <span class="font-bold text-slate-900">{{ $fila->total }} ({{ $porcentaje }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2.5 rounded-full">
                                <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $porcentaje }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-400">No hay sesiones registradas en este rango.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
@endsection
@extends('layouts.app')

@section('titulo', 'Panel del Psicólogo')

@section('contenido')
    <div class="space-y-6">
        <div
            class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span
                    class="text-xs font-bold uppercase text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full">
                    Administrador Total · Acceso Clínico AES-256
                </span>
                <h1 class="text-2xl font-bold text-slate-900 mt-2">Panel del Área de Psicología</h1>
                <p class="text-sm text-slate-500">Bienvenido(a), {{ auth()->user()->name }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('psicologo.agenda.index') }}"
                    class="bg-red-700 hover:bg-red-800 text-white text-xs font-semibold px-4 py-2.5 rounded-xl">
                    Ir a Agenda del Día
                </a>
                <a href="{{ route('psicologo.reportes.index') }}"
                    class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2.5 rounded-xl">
                    Reportes PDF/CSV
                </a>
            </div>
        </div>

        <!-- KPIs Rápidos -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('psicologo.agenda.index') }}"
                class="bg-white rounded-xl border border-slate-200 hover:border-red-400 p-5 shadow-sm transition">
                <p class="text-xs font-semibold text-slate-500 uppercase">Citas de Hoy</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $citasHoy }} / 6</p>
                <p class="text-xs text-slate-500 mt-1">Agenda operativa diaria</p>
            </a>

            <a href="{{ route('psicologo.pacientes.index') }}"
                class="bg-white rounded-xl border border-slate-200 hover:border-red-400 p-5 shadow-sm transition">
                <p class="text-xs font-semibold text-slate-500 uppercase">Pacientes Registrados</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalPacientes }}</p>
                <p class="text-xs text-slate-500 mt-1">Estudiantes, docentes y familiares</p>
            </a>

            <a href="{{ route('psicologo.padron.index') }}"
                class="bg-white rounded-xl border border-slate-200 hover:border-red-400 p-5 shadow-sm transition">
                <p class="text-xs font-semibold text-slate-500 uppercase">Padrón Cargado</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalPadron }}</p>
                <p class="text-xs text-slate-500 mt-1">Registros institucionales CSV</p>
            </a>

            <a href="{{ route('psicologo.casos.index') }}"
                class="bg-white rounded-xl border border-slate-200 hover:border-red-400 p-5 shadow-sm transition">
                <p class="text-xs font-semibold text-slate-500 uppercase">Casos Pendientes</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $casosPendientes }}</p>
                <p class="text-xs text-slate-500 mt-1">Derivaciones por revisar</p>
            </a>
        </div>

        <!-- Citas Programadas para Hoy -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="font-bold text-slate-900 text-base">Resumen de Citas de Hoy ({{ today()->format('d/m/Y') }})</h2>
                <a href="{{ route('psicologo.agenda.index') }}"
                    class="text-xs font-semibold text-red-700 hover:underline">Gestionar Agenda →</a>
            </div>

            @forelse($listaCitasHoy as $cita)
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    <div>
                        <span class="font-bold text-slate-900">{{ substr($cita->hora_inicio, 0, 5) }} -
                            {{ substr($cita->hora_fin, 0, 5) }}</span>
                        <span class="mx-2 text-slate-300">|</span>
                        <span class="font-medium text-slate-800">{{ $cita->paciente->nombre_completo }}</span>
                        <span class="text-xs text-slate-500">({{ ucfirst($cita->modalidad) }})</span>
                    </div>
                    <span
                        class="text-xs font-bold uppercase px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-700 self-start sm:self-center">
                        {{ str_replace('_', ' ', $cita->estado) }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-slate-500">No hay citas programadas para el día de hoy.</p>
            @endforelse
        </div>
    </div>
@endsection
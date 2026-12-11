@extends('layouts.app')

@section('titulo', 'Mi Panel')

@section('contenido')
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <span
                class="text-xs font-bold uppercase text-indigo-700 bg-indigo-50 border border-indigo-200 px-2.5 py-1 rounded-full">
                Perfil: {{ auth()->user()->rol }}
            </span>
            <h1 class="text-2xl font-bold text-slate-900 mt-2">Hola, {{ auth()->user()->name }}</h1>

            @if($paciente)
                <div
                    class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <div>
                        <span class="text-xs text-slate-500 block">DNI</span>
                        <strong class="font-mono text-slate-900">{{ $paciente->dni }}</strong>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Programa / Área</span>
                        <strong class="text-slate-900">{{ $paciente->carrera ?? 'No especificado' }}</strong>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Ciclo / Condición</span>
                        <strong class="text-slate-900">{{ $paciente->ciclo ?? $paciente->tipo_paciente }}</strong>
                    </div>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <h2 class="font-bold text-slate-900">Agendar una Cita Psicológica</h2>
                <p class="text-sm text-slate-600 mt-1">Consulta los bloques disponibles de 40 minutos entre 08:00 a.m. y
                    2:30 p.m. (Modalidad presencial o virtual).</p>
                <span class="inline-block mt-3 text-xs font-semibold text-slate-400">Módulo en construcción (Siguiente
                    fase)</span>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <h2 class="font-bold text-slate-900">Reportar o Derivar un Caso</h2>
                <p class="text-sm text-slate-600 mt-1">Si conoces a un compañero o estudiante que necesita apoyo
                    psicopedagógico, podrás reportarlo de forma confidencial.</p>
                <span class="inline-block mt-3 text-xs font-semibold text-slate-400">Módulo en construcción (Siguiente
                    fase)</span>
            </div>
        </div>
    </div>
@endsection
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

        <!-- Alertas / Notificaciones Internas (RF-05) -->
        @if($notificaciones->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-slate-900 text-sm">
                        Mis Notificaciones
                        @if($noLeidasCount > 0)
                            <span class="ml-1 bg-red-600 text-white text-xs px-2 py-0.5 rounded-full">{{ $noLeidasCount }}
                                nuevas</span>
                        @endif
                    </h2>
                    @if($noLeidasCount > 0)
                        <form method="POST" action="{{ route('notificaciones.leer') }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Marcar como
                                leídas</button>
                        </form>
                    @endif
                </div>
                <div class="space-y-2">
                    @foreach($notificaciones as $n)
                        <div
                            class="p-3 rounded-xl text-xs {{ $n->leida ? 'bg-slate-50 text-slate-500' : 'bg-amber-50 border border-amber-200 text-slate-800' }}">
                            <div class="flex justify-between gap-2">
                                <strong class="block">{{ $n->titulo }}</strong>
                                <span class="opacity-75">{{ $n->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-0.5">{{ $n->mensaje }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($proximaCita)
            <div
                class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase text-emerald-700">Tu Próxima Cita</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">
                        {{ $proximaCita->fecha->format('d/m/Y') }} · {{ substr($proximaCita->hora_inicio, 0, 5) }} -
                        {{ substr($proximaCita->hora_fin, 0, 5) }} ({{ ucfirst($proximaCita->modalidad) }})
                    </p>
                    <p class="text-xs text-slate-600">Estado: {{ ucfirst($proximaCita->estado) }}</p>
                </div>
                <a href="{{ route('citas.mias') }}"
                    class="bg-white border border-emerald-300 text-emerald-800 text-xs font-semibold px-4 py-2 rounded-xl hover:bg-emerald-100 transition text-center">
                    Gestionar Mis Citas
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <a href="{{ route('citas.reservar') }}"
                class="block bg-white rounded-xl border border-slate-200 hover:border-red-500 p-6 shadow-sm transition">
                <h2 class="font-bold text-slate-900">Agendar una Cita Psicológica →</h2>
                <p class="text-sm text-slate-600 mt-1">Consulta los bloques disponibles de 40 minutos entre 08:00 a.m. y
                    2:30 p.m. (Presencial o Virtual).</p>
            </a>

            <a href="{{ route('citas.mias') }}"
                class="block bg-white rounded-xl border border-slate-200 hover:border-red-500 p-6 shadow-sm transition">
                <h2 class="font-bold text-slate-900">Ver o Reprogramar Mis Citas →</h2>
                <p class="text-sm text-slate-600 mt-1">Revisa el estado de tus reservas, cancela o cambia tu horario en
                    tiempo real.</p>
            </a>
        </div>
    </div>
@endsection
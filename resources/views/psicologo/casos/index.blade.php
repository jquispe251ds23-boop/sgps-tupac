@extends('layouts.app')

@section('titulo', 'Bandeja de Casos Reportados')

@section('contenido')
    <div class="space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Bandeja de Casos Reportados / Derivados</h1>
                <p class="text-sm text-slate-500">Alertas enviadas por estudiantes, docentes y familiares (notas protegidas
                    con AES-256).</p>
            </div>
            <a href="{{ route('psicologo.pacientes.create') }}"
                class="inline-flex items-center justify-center bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2.5 rounded-xl">
                + Registrar Paciente en Consultorio
            </a>
        </div>

        <!-- Tarjetas de Resumen -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Pendientes</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $resumen['pendiente'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">En Revisión</p>
                <p class="text-2xl font-bold text-blue-600 mt-1">{{ $resumen['en_revision'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Atendidos</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $resumen['atendido'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Descartados</p>
                <p class="text-2xl font-bold text-slate-500 mt-1">{{ $resumen['descartado'] }}</p>
            </div>
        </div>

        <!-- Filtros -->
        <form method="GET" action="{{ route('psicologo.casos.index') }}"
            class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-wrap gap-3 text-sm">
            <input type="text" name="buscar" value="{{ $busqueda }}"
                placeholder="Buscar por nombre/DNI del afectado o reportante..."
                class="flex-1 min-w-[220px] px-3.5 py-2 border border-slate-300 rounded-xl outline-none focus:ring-2 focus:ring-red-700">
            <select name="estado" class="px-3.5 py-2 border border-slate-300 rounded-xl bg-white">
                <option value="">Todos los estados</option>
                <option value="pendiente" @selected($estado === 'pendiente')>Pendiente</option>
                <option value="en_revision" @selected($estado === 'en_revision')>En revisión</option>
                <option value="atendido" @selected($estado === 'atendido')>Atendido</option>
                <option value="descartado" @selected($estado === 'descartado')>Descartado</option>
            </select>
            <button type="submit"
                class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2 rounded-xl">Filtrar</button>
            @if($busqueda !== '' || $estado !== '')
                <a href="{{ route('psicologo.casos.index') }}"
                    class="px-3 py-2 text-xs text-slate-600 hover:text-slate-900">Limpiar</a>
            @endif
        </form>

        <!-- Lista de Casos -->
        <div class="space-y-4">
            @forelse($reportes as $rep)
                @php
                    $badge = match ($rep->estado) {
                        'pendiente' => 'bg-amber-100 text-amber-800',
                        'en_revision' => 'bg-blue-100 text-blue-800',
                        'atendido' => 'bg-emerald-100 text-emerald-800',
                        default => 'bg-slate-200 text-slate-600',
                    };
                @endphp

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <div class="lg:col-span-2 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $badge }}">
                                {{ str_replace('_', ' ', $rep->estado) }}
                            </span>
                            <span class="text-xs text-slate-500">{{ $rep->created_at->format('d/m/Y H:i') }}</span>
                            <span class="text-xs bg-slate-100 text-slate-700 px-2 py-0.5 rounded font-medium">
                                Reportado por: {{ ucfirst($rep->tipo_reportante) }}
                            </span>
                        </div>

                        <h2 class="text-lg font-bold text-slate-900">
                            {{ $rep->nombre_afectado }}
                            @if($rep->dni_afectado)
                                <span class="text-xs font-mono text-slate-500 font-normal">(DNI: {{ $rep->dni_afectado }})</span>
                            @endif
                        </h2>

                        @if($rep->carrera_afectado)
                            <p class="text-xs text-slate-500"><strong>Programa / Ciclo:</strong> {{ $rep->carrera_afectado }}</p>
                        @endif

                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm text-slate-700">
                            {{ $rep->descripcion_caso }}
                        </div>

                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600 pt-1">
                            <span><strong>Reportante:</strong> {{ $rep->nombre_reportante }}
                                ({{ $rep->contacto_reportante ?? 'Sin contacto' }})</span>
                            @if($rep->celular_afectado)
                                <a href="https://wa.me/51{{ $rep->celular_afectado }}?text={{ urlencode('Hola ' . $rep->nombre_afectado . ', te escribimos del Área de Psicología del IESTP Túpac Amaru para brindarte orientación.') }}"
                                    target="_blank" rel="noopener" class="text-emerald-700 font-semibold hover:underline">
                                    Contactar Afectado por WhatsApp ({{ $rep->celular_afectado }})
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Formulario de Seguimiento Privado (AES-256) -->
                    <form method="POST" action="{{ route('psicologo.casos.update', $rep) }}"
                        class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Estado del Caso</label>
                            <select name="estado"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs bg-white font-semibold">
                                <option value="pendiente" @selected($rep->estado === 'pendiente')>Pendiente</option>
                                <option value="en_revision" @selected($rep->estado === 'en_revision')>En Revisión</option>
                                <option value="atendido" @selected($rep->estado === 'atendido')>Atendido</option>
                                <option value="descartado" @selected($rep->estado === 'descartado')>Descartado</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Notas Privadas
                                (AES-256)</label>
                            <textarea name="notas_psicologo" rows="3" placeholder="Acciones tomadas o seguimiento..."
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs bg-white outline-none focus:ring-2 focus:ring-emerald-600">{{ $rep->notas_psicologo }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold py-2 rounded-xl transition">
                            Guardar Seguimiento
                        </button>
                    </form>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                    No hay casos reportados en esta categoría.
                </div>
            @endforelse
        </div>

        <div>
            {{ $reportes->links() }}
        </div>
    </div>
@endsection
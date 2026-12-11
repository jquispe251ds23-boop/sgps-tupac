@extends('layouts.app')

@section('titulo', 'Ficha Clínica · ' . $ficha->codigo_expediente)

@section('contenido')
    <div class="space-y-6">

        <!-- Cabecera del Expediente -->
        <div
            class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-bold bg-slate-900 text-white px-2.5 py-1 rounded-lg">
                        {{ $ficha->codigo_expediente }}
                    </span>
                    <span
                        class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $ficha->estado === 'activo' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                        Expediente {{ ucfirst($ficha->estado) }}
                    </span>
                    <span
                        class="text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-full">
                        Datos Cifrados AES-256 · Ley N° 29733
                    </span>
                </div>

                <h1 class="text-2xl font-bold text-slate-900 pt-1">{{ $paciente->nombre_completo }}</h1>
                <p class="text-sm text-slate-600">
                    DNI: <strong class="font-mono">{{ $paciente->dni }}</strong> ·
                    Perfil: <strong>{{ str_replace('_', ' ', $paciente->tipo_paciente) }}</strong> ·
                    {{ $paciente->carrera ?? 'Sin programa' }} {{ $paciente->ciclo ? "({$paciente->ciclo})" : '' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-center">
                    <span class="text-[11px] uppercase text-slate-500 font-semibold block">Sesiones</span>
                    <span class="text-lg font-bold text-slate-900">{{ $totalSesiones }}</span>
                </div>

                @if($paciente->celular)
                    <a href="https://wa.me/51{{ $paciente->celular }}" target="_blank" rel="noopener"
                        class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                        WhatsApp
                    </a>
                @endif

                <a href="{{ route('psicologo.agenda.index') }}"
                    class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold transition">
                    ← Ir a Agenda
                </a>
            </div>
        </div>

        <!-- Aviso cuando viene desde una Cita Confirmada (RN05) -->
        @if($citaActiva)
            <div
                class="bg-blue-50 border border-blue-300 text-blue-900 rounded-2xl p-4 text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <strong>Atendiendo Cita Confirmada:</strong>
                    {{ $citaActiva->fecha->format('d/m/Y') }} · {{ substr($citaActiva->hora_inicio, 0, 5) }} -
                    {{ substr($citaActiva->hora_fin, 0, 5) }}
                    ({{ ucfirst($citaActiva->modalidad) }}).
                    <span class="block text-xs text-blue-700 mt-0.5">Al guardar la sesión clínica, esta cita pasará
                        automáticamente a estado <strong>Atendida</strong> (RN05).</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-4 space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Columna Principal: Nueva Sesión + Historial Cronológico -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Formulario: Registrar Sesión Clínica -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm"
                    x-data="{ modalidad: @json(old('modalidad', $citaActiva?->modalidad ?? 'presencial')) }">
                    <h2 class="text-lg font-bold text-slate-900 mb-1">
                        Registrar Sesión Clínica #{{ $totalSesiones + 1 }}
                    </h2>
                    <p class="text-xs text-slate-500 mb-4">Los campos clínicos se guardarán cifrados con AES-256 en
                        PostgreSQL.</p>

                    <form method="POST" action="{{ route('psicologo.fichas.sesion.store', $paciente) }}" class="space-y-4">
                        @csrf
                        @if($citaActiva)
                            <input type="hidden" name="cita_id" value="{{ $citaActiva->id }}">
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="fecha_sesion"
                                    class="block text-xs font-semibold text-slate-700 uppercase mb-1">Fecha de Sesión
                                    *</label>
                                <input id="fecha_sesion" type="date" name="fecha_sesion"
                                    value="{{ old('fecha_sesion', $citaActiva?->fecha?->toDateString() ?? today()->toDateString()) }}"
                                    required
                                    class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                            </div>

                            <div>
                                <label for="modalidad"
                                    class="block text-xs font-semibold text-slate-700 uppercase mb-1">Modalidad *</label>
                                <select id="modalidad" name="modalidad" x-model="modalidad" required
                                    class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm bg-white outline-none focus:ring-2 focus:ring-red-700">
                                    <option value="presencial">Presencial</option>
                                    <option value="virtual">Virtual</option>
                                </select>
                            </div>
                        </div>

                        <div x-show="modalidad === 'virtual'" x-cloak>
                            <label for="enlace_virtual"
                                class="block text-xs font-semibold text-slate-700 uppercase mb-1">Enlace Virtual
                                (Opcional)</label>
                            <input id="enlace_virtual" type="url" name="enlace_virtual"
                                value="{{ old('enlace_virtual', $citaActiva?->enlace_virtual ?? '') }}"
                                placeholder="https://meet.google.com/..."
                                class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>

                        <div>
                            <label for="diagnostico"
                                class="block text-xs font-semibold text-slate-700 uppercase mb-1">Diagnóstico / Impresión
                                Clínica *</label>
                            <textarea id="diagnostico" name="diagnostico" rows="2" required
                                placeholder="Ej. Ansiedad académica moderada..."
                                class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-600">{{ old('diagnostico') }}</textarea>
                        </div>

                        <div>
                            <label for="observaciones_privadas"
                                class="block text-xs font-semibold text-slate-700 uppercase mb-1">Observaciones y Evolución
                                Privada *</label>
                            <textarea id="observaciones_privadas" name="observaciones_privadas" rows="4" required
                                placeholder="Detalle clínico confidencial de la sesión..."
                                class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-600">{{ old('observaciones_privadas') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="compromisos"
                                    class="block text-xs font-semibold text-slate-700 uppercase mb-1">Compromisos
                                    Acordados</label>
                                <textarea id="compromisos" name="compromisos" rows="2"
                                    placeholder="Acuerdos del estudiante..."
                                    class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-600">{{ old('compromisos') }}</textarea>
                            </div>

                            <div>
                                <label for="tareas_proxima_cita"
                                    class="block text-xs font-semibold text-slate-700 uppercase mb-1">Tareas / Plan Próxima
                                    Cita</label>
                                <textarea id="tareas_proxima_cita" name="tareas_proxima_cita" rows="2"
                                    placeholder="Pautas para el siguiente encuentro..."
                                    class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-600">{{ old('tareas_proxima_cita') }}</textarea>
                            </div>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit"
                                class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-6 py-2.5 rounded-xl transition shadow-sm">
                                Cifrar y Guardar Sesión Clínica
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Historial Cronológico con Filtro de Fechas (RF15) -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <h2 class="text-lg font-bold text-slate-900">Historial Cronológico de Sesiones</h2>

                        <form method="GET" action="{{ route('psicologo.fichas.show', $paciente) }}"
                            class="flex flex-wrap items-center gap-2 text-xs">
                            <input type="date" name="desde" value="{{ $desde }}"
                                class="px-2.5 py-1.5 border border-slate-300 rounded-lg">
                            <span class="text-slate-400">a</span>
                            <input type="date" name="hasta" value="{{ $hasta }}"
                                class="px-2.5 py-1.5 border border-slate-300 rounded-lg">
                            <button type="submit"
                                class="bg-slate-800 text-white px-3 py-1.5 rounded-lg font-semibold">Filtrar</button>
                            @if($desde || $hasta)
                                <a href="{{ route('psicologo.fichas.show', $paciente) }}"
                                    class="text-slate-500 hover:text-slate-900">Limpiar</a>
                            @endif
                        </form>
                    </div>

                    <div class="space-y-4">
                        @forelse($sesiones as $sesion)
                            <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/70 space-y-2">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="bg-red-700 text-white text-xs font-bold px-2.5 py-0.5 rounded-lg">
                                            Sesión #{{ $sesion->numero_sesion }}
                                        </span>
                                        <span
                                            class="text-sm font-bold text-slate-900">{{ $sesion->fecha_sesion->format('d/m/Y') }}</span>
                                        <span
                                            class="text-xs bg-white border border-slate-200 px-2 py-0.5 rounded text-slate-600">
                                            {{ ucfirst($sesion->modalidad) }}
                                        </span>
                                        @if($sesion->cita_id)
                                            <span class="text-[11px] text-emerald-700 font-medium">✓ Vinculada a cita</span>
                                        @endif
                                    </div>

                                    <form method="POST" action="{{ route('psicologo.fichas.sesion.destroy', $sesion) }}"
                                        onsubmit="return confirm('¿Eliminar esta sesión clínica del historial? Esta acción quedará auditada.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-xs text-red-600 hover:underline font-medium">Eliminar</button>
                                    </form>
                                </div>

                                <div class="text-sm space-y-1.5 pt-1">
                                    <p><strong class="text-slate-700">Diagnóstico:</strong> <span
                                            class="text-slate-900">{{ $sesion->diagnostico }}</span></p>
                                    <p><strong class="text-slate-700">Observaciones:</strong> <span
                                            class="text-slate-700">{{ $sesion->observaciones_privadas }}</span></p>
                                    @if($sesion->compromisos)
                                        <p><strong class="text-emerald-800">Compromisos:</strong> <span
                                                class="text-slate-700">{{ $sesion->compromisos }}</span></p>
                                    @endif
                                    @if($sesion->tareas_proxima_cita)
                                        <p><strong class="text-blue-800">Plan próxima cita:</strong> <span
                                                class="text-slate-700">{{ $sesion->tareas_proxima_cita }}</span></p>
                                    @endif
                                </div>

                                <p class="text-[11px] text-slate-400 pt-1">
                                    Registrado por Lic. {{ $sesion->psicologo->nombre_completo }} ·
                                    {{ $sesion->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 text-center py-6">No hay sesiones clínicas registradas en este
                                rango.</p>
                        @endforelse
                    </div>

                    <div>
                        {{ $sesiones->links() }}
                    </div>
                </div>
            </div>

            <!-- Columna Lateral: Datos Generales del Expediente (Cifrado AES-256) -->
            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900 mb-1">Datos Base del Expediente</h2>
                    <p class="text-xs text-slate-500 mb-4">Apertura: {{ $ficha->fecha_apertura->format('d/m/Y') }}</p>

                    <form method="POST" action="{{ route('psicologo.fichas.update', $paciente) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="motivo_consulta_inicial"
                                class="block text-xs font-semibold text-slate-700 uppercase mb-1">Motivo de Consulta Inicial
                                (Cifrado)</label>
                            <textarea id="motivo_consulta_inicial" name="motivo_consulta_inicial" rows="3"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-600">{{ old('motivo_consulta_inicial', $ficha->motivo_consulta_inicial) }}</textarea>
                        </div>

                        <div>
                            <label for="antecedentes"
                                class="block text-xs font-semibold text-slate-700 uppercase mb-1">Antecedentes Relevantes
                                (Cifrado)</label>
                            <textarea id="antecedentes" name="antecedentes" rows="5"
                                placeholder="Antecedentes familiares, académicos o médicos relevantes..."
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-600">{{ old('antecedentes', $ficha->antecedentes) }}</textarea>
                        </div>

                        <div>
                            <label for="estado" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Estado del
                                Expediente</label>
                            <select id="estado" name="estado"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                                <option value="activo" @selected($ficha->estado === 'activo')>Activo (En seguimiento)</option>
                                <option value="cerrado" @selected($ficha->estado === 'cerrado')>Cerrado / Alta</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full bg-red-700 hover:bg-red-800 text-white text-xs font-semibold py-2.5 rounded-xl transition">
                            Guardar Datos del Expediente
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
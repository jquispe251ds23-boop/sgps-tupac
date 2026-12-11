@extends('layouts.app')

@section('titulo', 'Configuración de Horarios')

@section('contenido')
    <div class="space-y-6" x-data="agendaConfig()">

        <!-- Encabezado -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Gestión de Disponibilidad Horaria</h1>
                <p class="text-sm text-slate-500">
                    Configura tus bloques semanales de <strong>40 minutos</strong> entre <strong>08:00 a.m. y 2:30
                        p.m.</strong> (máximo 6 citas por día · RN1).
                </p>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl px-4 py-2.5 shadow-sm text-right">
                <span class="text-xs font-semibold text-slate-500 uppercase block">Capacidad Semanal</span>
                <span class="text-lg font-bold text-slate-900" x-text="totalSemanal() + ' / 30 citas'"></span>
            </div>
        </div>

        <!-- Alerta dinámica si intenta seleccionar más de 6 bloques en un día -->
        <div x-show="alertaLimite" x-cloak x-transition
            class="bg-amber-50 border border-amber-300 text-amber-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
            <span x-text="alertaLimite"></span>
            <button @click="alertaLimite = ''" type="button" class="text-amber-900 font-bold ml-4">✕</button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Columna Principal: Horarios Lunes a Viernes -->
            <form method="POST" action="{{ route('psicologo.disponibilidad.actualizar') }}" class="lg:col-span-2 space-y-4">
                @csrf

                @foreach($diasSemana as $diaNum => $diaNombre)
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <div class="flex items-center gap-3">
                                <h2 class="font-bold text-slate-900 text-base">{{ $diaNombre }}</h2>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full"
                                    :class="dias[{{ $diaNum }}].length >= 6 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'"
                                    x-text="dias[{{ $diaNum }}].length + ' / 6 bloques'"></span>
                            </div>
                            <div class="flex gap-2 text-xs">
                                <button type="button" @click="seleccionarManana({{ $diaNum }})"
                                    class="text-slate-600 hover:text-red-700 font-medium">
                                    Mañana (6)
                                </button>
                                <span class="text-slate-300">|</span>
                                <button type="button" @click="limpiarDia({{ $diaNum }})"
                                    class="text-slate-500 hover:text-red-700">
                                    Desactivar día
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach($bloquesPermitidos as $inicio => $fin)
                                @php
                                    $etiqueta = substr($inicio, 0, 5) . ' - ' . substr($fin, 0, 5);
                                @endphp
                                <label class="cursor-pointer select-none">
                                    <input type="checkbox" name="bloques[{{ $diaNum }}][]" value="{{ $inicio }}"
                                        x-model="dias[{{ $diaNum }}]" @change="validarLimite({{ $diaNum }}, $event)"
                                        class="sr-only peer">
                                    <div
                                        class="p-2.5 rounded-xl border text-center transition
                                                        border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100
                                                        peer-checked:bg-emerald-50 peer-checked:border-emerald-500 peer-checked:text-emerald-800 peer-checked:font-semibold">
                                        <span class="text-xs sm:text-sm block">{{ $etiqueta }}</span>
                                        <span class="text-[10px] opacity-75">40 min</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="flex justify-end pt-2">
                    <button type="submit"
                        class="w-full sm:w-auto bg-red-700 hover:bg-red-800 text-white font-semibold px-6 py-3 rounded-xl text-sm shadow-sm transition">
                        Guardar Configuración Semanal
                    </button>
                </div>
            </form>

            <!-- Columna Lateral: Políticas y Excepciones / Feriados -->
            <div class="space-y-6">
                <!-- Tarjeta de Reglas Activas -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3">
                    <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-2">Políticas de Agenda (RN1)
                    </h3>
                    <ul class="text-xs text-slate-600 space-y-2">
                        <li>• <strong>Profesional:</strong> {{ $psicologo->nombre_completo }}</li>
                        <li>• <strong>Colegiatura:</strong> {{ $psicologo->numero_colegiatura ?? 'No registrada' }}</li>
                        <li>• <strong>Duración fija:</strong> 40 minutos por sesión.</li>
                        <li>• <strong>Franja permitida:</strong> 08:00 a.m. – 02:30 p.m.</li>
                        <li>• <strong>Tope diario:</strong> Máximo 6 citas activas/día.</li>
                        <li>• <strong>Vacaciones:</strong> Agenda operativa todo el año (RNF7).</li>
                    </ul>
                </div>

                <!-- Tarjeta de Excepciones y Feriados -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Excepciones y Días Feriados</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Bloquea días o turnos específicos en fechas puntuales.</p>
                    </div>

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg p-2.5 space-y-1">
                            @foreach($errors->all() as $error)
                                <p>• {{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('psicologo.disponibilidad.excepciones.store') }}"
                        class="space-y-3">
                        @csrf
                        <div>
                            <label for="fecha" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Fecha
                                *</label>
                            <input id="fecha" type="date" name="fecha" min="{{ today()->toDateString() }}"
                                value="{{ old('fecha') }}" required
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>

                        <div>
                            <label for="hora_inicio"
                                class="block text-xs font-semibold text-slate-700 uppercase mb-1">Bloque a bloquear</label>
                            <select id="hora_inicio" name="hora_inicio"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white outline-none focus:ring-2 focus:ring-red-700">
                                <option value="">Todo el día (Feriado / Suspensión)</option>
                                @foreach($bloquesPermitidos as $inicio => $fin)
                                    <option value="{{ $inicio }}">Solo {{ substr($inicio, 0, 5) }} - {{ substr($fin, 0, 5) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="motivo" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Motivo
                                *</label>
                            <input id="motivo" type="text" name="motivo" value="{{ old('motivo') }}" required
                                placeholder="Ej. Feriado institucional / Reunión"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>

                        <button type="submit"
                            class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold py-2.5 rounded-xl transition">
                            + Bloquear Fecha / Turno
                        </button>
                    </form>

                    <!-- Lista de Excepciones Próximas -->
                    <div class="pt-3 border-t border-slate-100 space-y-2">
                        <h4 class="text-xs font-bold text-slate-700 uppercase">Bloqueos Próximos
                            ({{ $excepciones->count() }})</h4>
                        @forelse($excepciones as $exc)
                            <div
                                class="flex items-start justify-between gap-2 bg-red-50/70 border border-red-200 rounded-xl p-2.5 text-xs">
                                <div>
                                    <p class="font-bold text-red-900">
                                        {{ $exc->fecha->format('d/m/Y') }}
                                        <span class="font-normal text-red-700">
                                            ({{ $exc->hora_inicio ? substr($exc->hora_inicio, 0, 5) : 'Todo el día' }})
                                        </span>
                                    </p>
                                    <p class="text-red-800">{{ $exc->motivo }}</p>
                                </div>
                                <form method="POST" action="{{ route('psicologo.disponibilidad.excepciones.destroy', $exc) }}"
                                    onsubmit="return confirm('¿Eliminar este bloqueo?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-bold px-1.5"
                                        title="Quitar bloqueo">✕</button>
                                </form>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">No hay bloqueos ni feriados próximos registrados.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function agendaConfig() {
            return {
                dias: @json($activosPorDia),
                alertaLimite: '',

                validarLimite(dia, event) {
                    if (event.target.checked && this.dias[dia].length > 6) {
                        this.dias[dia] = this.dias[dia].filter(h => h !== event.target.value);
                        event.target.checked = false;
                        this.alertaLimite = 'Regla de Negocio RN1: Solo puedes habilitar un máximo de 6 sesiones por día.';
                    }
                },

                seleccionarManana(dia) {
                    this.dias[dia] = ['08:00:00', '08:40:00', '09:20:00', '10:00:00', '10:40:00', '11:20:00'];
                    this.alertaLimite = '';
                },

                limpiarDia(dia) {
                    this.dias[dia] = [];
                    this.alertaLimite = '';
                },

                totalSemanal() {
                    return Object.values(this.dias).reduce((acc, lista) => acc + lista.length, 0);
                }
            }
        }
    </script>
@endsection
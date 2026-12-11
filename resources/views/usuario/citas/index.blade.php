@extends('layouts.app')

@section('titulo', 'Mis Citas')

@section('contenido')
    <div class="max-w-4xl mx-auto space-y-6" x-data="misCitasApp()">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Mis Citas Programadas</h1>
                <p class="text-sm text-slate-500">Consulta tu historial de reservas, cancela o reprograma en tiempo real
                    (RN4).</p>
            </div>
            <a href="{{ route('citas.reservar') }}"
                class="inline-flex items-center justify-center bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                + Agendar Nueva Cita
            </a>
        </div>

        <div class="space-y-4">
            @forelse($citas as $cita)
                @php
                    $badge = match ($cita->estado) {
                        'reservada' => 'bg-amber-100 text-amber-800',
                        'confirmada' => 'bg-emerald-100 text-emerald-800',
                        'atendida' => 'bg-blue-100 text-blue-800',
                        'no_show' => 'bg-red-100 text-red-800',
                        'cancelada', 'reprogramada' => 'bg-slate-200 text-slate-600',
                        default => 'bg-slate-100 text-slate-700',
                    };
                @endphp

                <div
                    class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $badge }}">
                                {{ str_replace('_', ' ', $cita->estado) }}
                            </span>
                            <span class="text-sm font-bold text-slate-900">
                                {{ $cita->fecha->format('d/m/Y') }} · {{ substr($cita->hora_inicio, 0, 5) }} -
                                {{ substr($cita->hora_fin, 0, 5) }}
                            </span>
                        </div>

                        <p class="text-sm text-slate-700">
                            <strong>Psicólogo(a):</strong> Lic. {{ $cita->psicologo->nombre_completo }}
                        </p>
                        <p class="text-xs text-slate-500">
                            <strong>Modalidad:</strong> {{ ucfirst($cita->modalidad) }}
                            @if($cita->modalidad === 'virtual' && $cita->enlace_virtual)
                                · <a href="{{ $cita->enlace_virtual }}" target="_blank" rel="noopener"
                                    class="text-indigo-700 font-semibold underline">Ingresar a sesión virtual</a>
                            @elseif($cita->modalidad === 'presencial')
                                · Consultorio de Psicología (IESTP Túpac Amaru)
                            @endif
                        </p>
                        @if($cita->motivo_consulta)
                            <p class="text-xs text-slate-500"><strong>Motivo:</strong> {{ $cita->motivo_consulta }}</p>
                        @endif
                        @if($cita->motivo_cancelacion)
                            <p class="text-xs text-red-700"><strong>Nota:</strong> {{ $cita->motivo_cancelacion }}</p>
                        @endif
                    </div>

                    @if(in_array($cita->estado, ['reservada', 'confirmada'], true))
                        <div class="flex flex-wrap sm:flex-nowrap gap-2">
                            <button type="button"
                                @click="abrirReprogramar({{ $cita->id }}, {{ $cita->psicologo_id }}, '{{ $cita->fecha->toDateString() }}')"
                                class="flex-1 sm:flex-none px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold transition">
                                Reprogramar
                            </button>
                            <button type="button" @click="abrirCancelar({{ $cita->id }})"
                                class="flex-1 sm:flex-none px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-xs font-semibold transition">
                                Cancelar Cita
                            </button>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                    Aún no tienes citas registradas. Pulsa <strong>+ Agendar Nueva Cita</strong> para reservar un turno.
                </div>
            @endforelse
        </div>

        <div>
            {{ $citas->links() }}
        </div>

        <!-- Modal Cancelar Cita -->
        <div x-show="modalCancelar" x-cloak class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
            <div @click.away="modalCancelar = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
                <h2 class="text-lg font-bold text-slate-900">Cancelar Cita</h2>
                <p class="text-xs text-slate-600">El horario se liberará al instante para otros estudiantes sin borrar el
                    registro histórico.</p>

                <form method="POST" :action="`{{ url('/mis-citas') }}/${citaIdActiva}/cancelar`" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Motivo de cancelación
                            *</label>
                        <textarea name="motivo_cancelacion" rows="3" required
                            placeholder="Ej. Cruce con evaluación académica..."
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="modalCancelar = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600">Volver</button>
                        <button type="submit"
                            class="px-4 py-2 bg-red-700 hover:bg-red-800 text-white text-xs font-semibold rounded-xl">Confirmar
                            Cancelación</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Reprogramar Cita -->
        <div x-show="modalReprogramar" x-cloak
            class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
            <div @click.away="modalReprogramar = false"
                class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
                <h2 class="text-lg font-bold text-slate-900">Reprogramar Cita</h2>
                <p class="text-xs text-slate-600">Selecciona la nueva fecha y un bloque horario disponible de 40 minutos.
                </p>

                <form method="POST" :action="`{{ url('/mis-citas') }}/${citaIdActiva}/reprogramar`" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nueva Fecha *</label>
                        <input type="date" name="fecha" x-model="nuevaFecha" @change="cargarBloquesReprogramar()"
                            min="{{ today()->toDateString() }}" required
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nuevo Horario *</label>
                        <input type="hidden" name="hora_inicio" x-model="nuevaHora">
                        <p x-show="mensajeRep" class="text-xs text-amber-700 mb-2" x-text="mensajeRep"></p>
                        <div class="grid grid-cols-2 gap-2 max-h-48 overflow-y-auto">
                            <template x-for="b in bloquesRep" :key="b.hora_inicio">
                                <button type="button" :disabled="!b.disponible" @click="nuevaHora = b.hora_inicio" :class="{
                                            'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed line-through': !b.disponible,
                                            'bg-red-700 text-white border-red-700': b.disponible && nuevaHora === b.hora_inicio,
                                            'bg-white text-slate-700 border-slate-300': b.disponible && nuevaHora !== b.hora_inicio
                                        }" class="py-2 px-2 rounded-xl border text-xs font-semibold"
                                    x-text="b.etiqueta"></button>
                            </template>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalReprogramar = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600">Cancelar</button>
                        <button type="submit" :disabled="!nuevaHora"
                            :class="nuevaHora ? 'bg-red-700 hover:bg-red-800 text-white' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                            class="px-4 py-2 text-xs font-semibold rounded-xl">Guardar Nuevo Horario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function misCitasApp() {
            return {
                modalCancelar: false,
                modalReprogramar: false,
                citaIdActiva: null,
                psicologoIdActivo: null,
                nuevaFecha: '',
                nuevaHora: '',
                bloquesRep: [],
                mensajeRep: '',

                abrirCancelar(id) {
                    this.citaIdActiva = id;
                    this.modalCancelar = true;
                },

                abrirReprogramar(id, psicologoId, fechaActual) {
                    this.citaIdActiva = id;
                    this.psicologoIdActivo = psicologoId;
                    this.nuevaFecha = fechaActual;
                    this.nuevaHora = '';
                    this.modalReprogramar = true;
                    this.cargarBloquesReprogramar();
                },

                async cargarBloquesReprogramar() {
                    if (!this.psicologoIdActivo || !this.nuevaFecha) return;
                    this.nuevaHora = '';
                    const res = await fetch(`{{ route('citas.bloques') }}?psicologo_id=${this.psicologoIdActivo}&fecha=${this.nuevaFecha}`);
                    const data = await res.json();
                    this.bloquesRep = data.bloques ?? [];
                    this.mensajeRep = data.disponible_dia ? '' : (data.mensaje ?? '');
                }
            }
        }
    </script>
@endsection
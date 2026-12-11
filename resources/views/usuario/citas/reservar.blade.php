@extends('layouts.app')

@section('titulo', 'Agendar Cita Psicológica')

@section('contenido')
    <div class="max-w-xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-8" x-data="reservaApp()">

        <div class="border-b border-slate-100 pb-4 mb-5">
            <span
                class="text-[11px] font-bold uppercase text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">
                Servicio Gratuito y Confidencial · Ley N° 29733
            </span>
            <h1 class="text-xl font-bold text-slate-900 mt-2">Reservar Cita Psicopedagógica</h1>
            <p class="text-xs sm:text-sm text-slate-500">Sesiones de 40 minutos • Lunes a Viernes de 08:00 a.m. a 2:30 p.m.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3 space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if($psicologos->isEmpty())
            <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-xl p-4 text-sm">
                Actualmente no hay profesionales activos para recibir reservas.
            </div>
        @else
            <form method="POST" action="{{ route('citas.store') }}" class="space-y-5">
                @csrf

                <!-- Profesional -->
                <div>
                    <label for="psicologo_id" class="block text-xs font-bold text-slate-700 uppercase mb-1">1.
                        Especialista</label>
                    <select id="psicologo_id" name="psicologo_id" x-model="psicologoId" @change="cargarBloques()"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm bg-white outline-none focus:ring-2 focus:ring-red-700">
                        @foreach($psicologos as $psi)
                            <option value="{{ $psi->id }}">Lic. {{ $psi->nombre_completo }} ({{ $psi->especialidad }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Fecha -->
                <div>
                    <label for="fecha" class="block text-xs font-bold text-slate-700 uppercase mb-1">2. Fecha de
                        Atención</label>
                    <input id="fecha" type="date" name="fecha" x-model="fecha" @change="cargarBloques()"
                        min="{{ today()->toDateString() }}" required
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                </div>

                <!-- Modalidad -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">3. Modalidad</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="modalidad" value="presencial" x-model="modalidad" class="sr-only peer">
                            <div
                                class="py-2.5 px-3 text-center rounded-xl border text-sm font-medium border-slate-300 text-slate-600 peer-checked:bg-red-50 peer-checked:border-red-700 peer-checked:text-red-800 peer-checked:font-bold">
                                Presencial (Consultorio)
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="modalidad" value="virtual" x-model="modalidad" class="sr-only peer">
                            <div
                                class="py-2.5 px-3 text-center rounded-xl border text-sm font-medium border-slate-300 text-slate-600 peer-checked:bg-red-50 peer-checked:border-red-700 peer-checked:text-red-800 peer-checked:font-bold">
                                Virtual (Enlace)
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Bloques Horarios en Tiempo Real -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-700 uppercase">4. Horarios Disponibles (40 min)</label>
                        <span x-show="cargando" x-cloak class="text-xs text-slate-500">Consultando agenda...</span>
                    </div>

                    <input type="hidden" name="hora_inicio" x-model="horaSeleccionada">

                    <p x-show="mensaje" class="text-xs mb-2 font-medium"
                        :class="disponibleDia ? 'text-slate-500' : 'text-amber-700'" x-text="mensaje"></p>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5" x-show="bloques.length > 0">
                        <template x-for="b in bloques" :key="b.hora_inicio">
                            <button type="button" :disabled="!b.disponible" @click="horaSeleccionada = b.hora_inicio" :class="{
                                            'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed line-through': !b.disponible,
                                            'bg-red-700 text-white border-red-700 shadow-sm': b.disponible && horaSeleccionada === b.hora_inicio,
                                            'bg-white text-slate-700 border-slate-300 hover:border-red-600': b.disponible && horaSeleccionada !== b.hora_inicio
                                        }" class="py-2.5 px-2 rounded-xl border text-xs font-semibold transition text-center">
                                <span class="block" x-text="b.etiqueta"></span>
                                <span class="text-[10px] font-normal opacity-80" x-text="b.estado_texto"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Motivo Breve -->
                <div>
                    <label for="motivo_consulta" class="block text-xs font-bold text-slate-700 uppercase mb-1">5. Motivo Breve
                        (Opcional)</label>
                    <input id="motivo_consulta" type="text" name="motivo_consulta" value="{{ old('motivo_consulta') }}"
                        maxlength="255" placeholder="Ej. Orientación académica, manejo de estrés..."
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-xs text-blue-800">
                    Si no puedes asistir, recuerda cancelar o reprogramar desde <strong>Mis Citas</strong> para liberar tu cupo
                    en tiempo real a otro compañero.
                </div>

                <button type="submit" :disabled="!horaSeleccionada"
                    :class="horaSeleccionada ? 'bg-red-700 hover:bg-red-800 text-white shadow-sm' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                    class="w-full py-3 rounded-xl font-bold text-sm transition">
                    Confirmar Reserva de Cita
                </button>
            </form>
        @endif
    </div>

    <script>
        function reservaApp() {
            return {
                psicologoId: @json(old('psicologo_id', $psicologos->first()?->id)),
                fecha: @json(old('fecha', $fechaInicial)),
                modalidad: @json(old('modalidad', 'presencial')),
                horaSeleccionada: '',
                bloques: [],
                disponibleDia: false,
                mensaje: '',
                cargando: false,

                init() {
                    if (this.psicologoId && this.fecha) {
                        this.cargarBloques();
                    }
                },

                async cargarBloques() {
                    if (!this.psicologoId || !this.fecha) return;
                    this.cargando = true;
                    this.horaSeleccionada = '';
                    this.bloques = [];

                    try {
                        const url = `{{ route('citas.bloques') }}?psicologo_id=${this.psicologoId}&fecha=${this.fecha}`;
                        const res = await fetch(url);
                        const data = await res.json();
                        this.bloques = data.bloques ?? [];
                        this.disponibleDia = data.disponible_dia ?? false;
                        this.mensaje = data.mensaje ?? '';
                    } catch (e) {
                        this.mensaje = 'Error al consultar la disponibilidad.';
                    } finally {
                        this.cargando = false;
                    }
                }
            }
        }
    </script>
@endsection
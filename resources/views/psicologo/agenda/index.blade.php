@extends('layouts.app')

@section('titulo', 'Agenda del Día')

@section('contenido')
    <div class="space-y-6" x-data="agendaPsicologo()">

        <!-- Encabezado y Selector de Fecha -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Agenda de Citas del Día</h1>
                <p class="text-sm text-slate-500">
                    Fecha seleccionada: <strong>{{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}</strong> ·
                    Cupos usados: <strong
                        class="{{ $citasActivasCount >= 6 ? 'text-red-700' : 'text-emerald-700' }}">{{ $citasActivasCount }}
                        / 6 sesiones</strong>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('psicologo.agenda.index') }}" class="flex items-center gap-2">
                    <input type="date" name="fecha" value="{{ $fecha }}"
                        class="px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white outline-none focus:ring-2 focus:ring-red-700">
                    <button type="submit"
                        class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-3.5 py-2.5 rounded-xl">
                        Ver Fecha
                    </button>
                    <a href="{{ route('psicologo.agenda.index') }}"
                        class="bg-white border border-slate-300 text-slate-700 text-xs font-semibold px-3 py-2.5 rounded-xl hover:bg-slate-50">
                        Hoy
                    </a>
                </form>

                <button type="button" @click="abrirModalAgendar()"
                    class="bg-red-700 hover:bg-red-800 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    + Agendar en Consultorio
                </button>
            </div>
        </div>

        <!-- Panel de Alertas Visuales Internas (RF-05) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm"
            x-data="{ verAlertas: {{ $noLeidasCount > 0 ? 'true' : 'false' }} }">
            <div class="flex items-center justify-between">
                <button type="button" @click="verAlertas = !verAlertas"
                    class="flex items-center gap-2 text-sm font-bold text-slate-800">
                    <span>Notificaciones del Sistema</span>
                    @if($noLeidasCount > 0)
                        <span class="bg-red-600 text-white text-xs px-2 py-0.5 rounded-full">{{ $noLeidasCount }} nuevas</span>
                    @else
                        <span class="bg-slate-100 text-slate-500 text-xs px-2 py-0.5 rounded-full">Al día</span>
                    @endif
                </button>

                @if($noLeidasCount > 0)
                    <form method="POST" action="{{ route('notificaciones.leer') }}">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">
                            Marcar todas como leídas
                        </button>
                    </form>
                @endif
            </div>

            <div x-show="verAlertas" x-cloak class="mt-3 pt-3 border-t border-slate-100 space-y-2 max-h-48 overflow-y-auto">
                @forelse($notificaciones as $n)
                    <div
                        class="p-2.5 rounded-xl text-xs flex items-start justify-between gap-3 {{ $n->leida ? 'bg-slate-50 text-slate-500' : 'bg-amber-50 border border-amber-200 text-slate-800' }}">
                        <div>
                            <p class="font-bold">{{ $n->titulo }}</p>
                            <p>{{ $n->mensaje }}</p>
                        </div>
                        <span class="text-[11px] whitespace-nowrap opacity-75">{{ $n->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No hay notificaciones registradas aún.</p>
                @endforelse
            </div>
        </div>

        <!-- Lista de Citas del Día -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Horario</th>
                        <th class="px-5 py-3">Paciente</th>
                        <th class="px-5 py-3">Modalidad / Motivo</th>
                        <th class="px-5 py-3">Estado</th>
                        <th class="px-5 py-3">Recordatorio</th>
                        <th class="px-5 py-3 text-right">Gestión</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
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
                            $mensajeWsp = "Hola {$cita->paciente->nombres}, te recordamos tu cita en el Área de Psicología del IESTP Túpac Amaru el día {$cita->fecha->format('d/m/Y')} a las " . substr($cita->hora_inicio, 0, 5) . " (Modalidad: {$cita->modalidad}).";
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-bold text-slate-900 whitespace-nowrap">
                                {{ substr($cita->hora_inicio, 0, 5) }} - {{ substr($cita->hora_fin, 0, 5) }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $cita->paciente->nombre_completo }}</div>
                                <div class="text-xs text-slate-500">
                                    DNI: {{ $cita->paciente->dni }} ·
                                    {{ str_replace('_', ' ', $cita->paciente->tipo_paciente) }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="px-2 py-0.5 rounded text-xs font-medium {{ $cita->modalidad === 'virtual' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ ucfirst($cita->modalidad) }}
                                </span>
                                @if($cita->motivo_consulta)
                                    <p class="text-xs text-slate-500 mt-1">{{ $cita->motivo_consulta }}</p>
                                @endif
                                @if($cita->enlace_virtual)
                                    <a href="{{ $cita->enlace_virtual }}" target="_blank" rel="noopener"
                                        class="text-xs text-indigo-700 underline block mt-0.5">Enlace virtual</a>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $badge }}">
                                    {{ str_replace('_', ' ', $cita->estado) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if($cita->paciente->celular && in_array($cita->estado, ['reservada', 'confirmada'], true))
                                    <a href="https://wa.me/51{{ $cita->paciente->celular }}?text={{ urlencode($mensajeWsp) }}"
                                        target="_blank" rel="noopener"
                                        class="inline-flex items-center gap-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-lg text-xs font-semibold">
                                        Enviar WhatsApp
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1">
                                @if($cita->estado === 'reservada')
                                    <button type="button"
                                        @click="abrirModalConfirmar({{ $cita->id }}, '{{ $cita->modalidad }}', '{{ $cita->enlace_virtual }}')"
                                        class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                        Confirmar
                                    </button>
                                @endif

                                @if($cita->estado === 'confirmada')
                                    <a href="{{ route('psicologo.fichas.show', ['paciente' => $cita->paciente_id, 'cita_id' => $cita->id]) }}"
                                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                        Atender (Ficha)
                                    </a>
                                @endif

                                @if($cita->estado === 'atendida')
                                    <a href="{{ route('psicologo.fichas.show', $cita->paciente_id) }}"
                                        class="inline-block bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                        Ver Ficha
                                    </a>
                                @endif

                                @if(in_array($cita->estado, ['reservada', 'confirmada'], true))
                                    <form method="POST" action="{{ route('psicologo.agenda.noshow', $cita) }}" class="inline"
                                        onsubmit="return confirm('¿Marcar inasistencia (No-Show) para este paciente?');">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                            class="bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                            No-Show
                                        </button>
                                    </form>

                                    <button type="button" @click="abrirModalCancelar({{ $cita->id }})"
                                        class="bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                        Cancelar
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                No hay citas registradas para la fecha {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- MODAL: Agendar Cita Directa en Consultorio -->
        <div x-show="modalAgendar" x-cloak class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
            <div @click.away="modalAgendar = false"
                class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-lg font-bold text-slate-900">Agendar Cita en Consultorio</h2>
                    <button type="button" @click="modalAgendar = false"
                        class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
                </div>

                <form method="POST" action="{{ route('psicologo.agenda.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label class="block text-xs font-semibold text-slate-700 uppercase">Paciente (Estudiante /
                                Docente / Familiar) *</label>
                            <a href="{{ route('psicologo.pacientes.create') }}"
                                class="text-xs text-red-700 font-semibold hover:underline">+ Nuevo Paciente</a>
                        </div>
                        <select name="paciente_id" required
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white outline-none focus:ring-2 focus:ring-red-700">
                            <option value="">Seleccione un paciente...</option>
                            @foreach($pacientes as $pac)
                                <option value="{{ $pac->id }}">
                                    {{ $pac->dni }} - {{ $pac->apellidos }}, {{ $pac->nombres }}
                                    ({{ str_replace('_', ' ', $pac->tipo_paciente) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Fecha *</label>
                            <input type="date" name="fecha" x-model="agendarFecha" @change="cargarBloques()"
                                min="{{ today()->toDateString() }}" required
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Modalidad *</label>
                            <select name="modalidad" x-model="agendarModalidad"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                                <option value="presencial">Presencial</option>
                                <option value="virtual">Virtual</option>
                            </select>
                        </div>
                    </div>

                    <div x-show="agendarModalidad === 'virtual'">
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Enlace Virtual
                            (Opcional)</label>
                        <input type="url" name="enlace_virtual" placeholder="https://meet.google.com/..."
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Bloque Horario (40 min)
                            *</label>
                        <input type="hidden" name="hora_inicio" x-model="agendarHora">
                        <p x-show="agendarMensaje" class="text-xs text-amber-700 mb-2" x-text="agendarMensaje"></p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                            <template x-for="b in agendarBloques" :key="b.hora_inicio">
                                <button type="button" :disabled="!b.disponible" @click="agendarHora = b.hora_inicio" :class="{
                                            'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed line-through': !b.disponible,
                                            'bg-red-700 text-white border-red-700': b.disponible && agendarHora === b.hora_inicio,
                                            'bg-white text-slate-700 border-slate-300': b.disponible && agendarHora !== b.hora_inicio
                                        }" class="py-2 px-2 rounded-xl border text-xs font-semibold"
                                    x-text="b.etiqueta"></button>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Motivo de Consulta</label>
                        <input type="text" name="motivo_consulta" maxlength="255" placeholder="Opcional"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalAgendar = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600">Cancelar</button>
                        <button type="submit" :disabled="!agendarHora"
                            :class="agendarHora ? 'bg-red-700 hover:bg-red-800 text-white' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                            class="px-5 py-2.5 text-xs font-semibold rounded-xl">Guardar Cita</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL: Confirmar Cita -->
        <div x-show="modalConfirmar" x-cloak
            class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
            <div @click.away="modalConfirmar = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
                <h2 class="text-lg font-bold text-slate-900">Confirmar Cita</h2>
                <form method="POST" :action="`{{ url('/psicologo/agenda') }}/${citaIdActiva}/confirmar`" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div x-show="confirmarModalidad === 'virtual'">
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Enlace de Videollamada
                            (Meet/Zoom)</label>
                        <input type="url" name="enlace_virtual" x-model="confirmarEnlace"
                            placeholder="https://meet.google.com/..."
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <p class="text-xs text-slate-600">Al confirmar, el paciente recibirá una alerta en su panel y la cita
                        quedará habilitada para registrar atención clínica.</p>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="modalConfirmar = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600">Volver</button>
                        <button type="submit"
                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl">Confirmar
                            Cita</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL: Cancelar Cita -->
        <div x-show="modalCancelar" x-cloak class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
            <div @click.away="modalCancelar = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
                <h2 class="text-lg font-bold text-slate-900">Cancelar Cita</h2>
                <form method="POST" :action="`{{ url('/psicologo/agenda') }}/${citaIdActiva}/cancelar`" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Motivo de cancelación
                            *</label>
                        <textarea name="motivo_cancelacion" rows="3" required placeholder="Indica el motivo..."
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
    </div>

    <script>
        function agendaPsicologo() {
            return {
                modalAgendar: false,
                modalConfirmar: false,
                modalCancelar: false,
                citaIdActiva: null,
                confirmarModalidad: 'presencial',
                confirmarEnlace: '',

                psicologoId: {{ $psicologo->id }},
                agendarFecha: '{{ $fecha }}',
                agendarModalidad: 'presencial',
                agendarHora: '',
                agendarBloques: @json($disponibilidadFecha['bloques']),
                agendarMensaje: @json($disponibilidadFecha['disponible_dia'] ? '' : $disponibilidadFecha['mensaje']),

                abrirModalAgendar() {
                    this.modalAgendar = true;
                    this.cargarBloques();
                },

                abrirModalConfirmar(id, modalidad, enlace) {
                    this.citaIdActiva = id;
                    this.confirmarModalidad = modalidad;
                    this.confirmarEnlace = enlace || '';
                    this.modalConfirmar = true;
                },

                abrirModalCancelar(id) {
                    this.citaIdActiva = id;
                    this.modalCancelar = true;
                },

                async cargarBloques() {
                    if (!this.agendarFecha) return;
                    this.agendarHora = '';
                    const res = await fetch(`{{ route('citas.bloques') }}?psicologo_id=${this.psicologoId}&fecha=${this.agendarFecha}`);
                    const data = await res.json();
                    this.agendarBloques = data.bloques ?? [];
                    this.agendarMensaje = data.disponible_dia ? '' : (data.mensaje ?? '');
                }
            }
        }
    </script>
@endsection
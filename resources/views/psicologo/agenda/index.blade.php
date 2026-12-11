@extends('layouts.app')

@section('titulo', 'Agenda por Fecha')

@section('contenido')
    <div class="space-y-6" x-data="agendaPsicologo()">

        <!-- Encabezado y Navegación Rápida por Fecha -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Agenda del {{ $fechaCarbon->locale('es')->translatedFormat('l d \d\e F, Y') }}
                </h1>
                <p class="text-sm text-slate-500">
                    Visualiza bloques libres, bloquea turnos puntuales de esta fecha o gestiona tus reservas ·
                    Cupos usados: <strong
                        class="{{ $citasActivasCount >= 6 ? 'text-red-700' : 'text-emerald-700' }}">{{ $citasActivasCount }}
                        / 6 sesiones</strong>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('psicologo.agenda.index', ['fecha' => $fechaCarbon->copy()->subDay()->toDateString()]) }}"
                    class="bg-white border border-slate-300 text-slate-700 text-xs font-semibold px-3 py-2.5 rounded-xl hover:bg-slate-50">
                    ← Día anterior
                </a>

                <form method="GET" action="{{ route('psicologo.agenda.index') }}" class="flex items-center gap-1.5">
                    <input type="date" name="fecha" value="{{ $fecha }}" onchange="this.form.submit()"
                        class="px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white outline-none focus:ring-2 focus:ring-red-700">
                </form>

                <a href="{{ route('psicologo.agenda.index') }}"
                    class="bg-white border border-slate-300 text-slate-700 text-xs font-semibold px-3 py-2.5 rounded-xl hover:bg-slate-50">
                    Hoy
                </a>

                <a href="{{ route('psicologo.agenda.index', ['fecha' => $fechaCarbon->copy()->addDay()->toDateString()]) }}"
                    class="bg-white border border-slate-300 text-slate-700 text-xs font-semibold px-3 py-2.5 rounded-xl hover:bg-slate-50">
                    Día siguiente →
                </a>

                @if(!$esFechaPasada && !$excepcionDiaCompleto)
                    <button type="button" @click="abrirModalBloquear('', 'Todo el día')"
                        class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-3.5 py-2.5 rounded-xl">
                        Bloquear Día
                    </button>
                @endif
            </div>
        </div>

        <!-- Aviso si todo el día está bloqueado -->
        @if($excepcionDiaCompleto)
            <div
                class="bg-red-50 border border-red-300 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-sm text-red-900">
                    <strong>Día completo bloqueado:</strong> {{ $excepcionDiaCompleto->motivo }}
                </div>
                <form method="POST" action="{{ route('psicologo.disponibilidad.excepciones.destroy', $excepcionDiaCompleto) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="bg-red-700 hover:bg-red-800 text-white text-xs font-semibold px-4 py-2 rounded-xl">
                        Desbloquear Día Completo
                    </button>
                </form>
            </div>
        @endif

        <!-- Panel de Alertas Visuales Internas (RF-05) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm" x-data="{ verAlertas: false }">
            <div class="flex items-center justify-between">
                <button type="button" @click="verAlertas = !verAlertas"
                    class="flex items-center gap-2 text-sm font-bold text-slate-800">
                    <span>Notificaciones del Sistema</span>
                    @if($noLeidasCount > 0)
                        <span class="bg-red-600 text-white text-xs px-2 py-0.5 rounded-full">{{ $noLeidasCount }} nuevas</span>
                    @else
                        <span class="bg-slate-100 text-slate-500 text-xs px-2 py-0.5 rounded-full">Al día</span>
                    @endif
                    <span class="text-xs text-slate-400 font-normal"
                        x-text="verAlertas ? '(ocultar)' : '(ver detalle)'"></span>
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

        <!-- PARRILLA VISUAL DE BLOQUES DEL DÍA (Libres vs Ocupados vs Bloqueados) -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Bloques Horarios de la Fecha (40 min)</h2>
                <a href="{{ route('psicologo.disponibilidad.index') }}"
                    class="text-xs font-semibold text-red-700 hover:underline">
                    Configurar Plantilla Semanal →
                </a>
            </div>

            @if(empty($bloquesDelDia))
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                    No hay bloques configurados para este día (Sábado/Domingo o día desactivado en plantilla semanal).
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($bloquesDelDia as $bloque)
                        @php
                            $estado = $bloque['estado_bloque'];
                            $cita = $bloque['cita'];
                            $exc = $bloque['excepcion'];
                        @endphp

                        @if($estado === 'libre')
                            <!-- BLOQUE DISPONIBLE -->
                            <div
                                class="bg-emerald-50/70 border-2 border-emerald-300 rounded-2xl p-4 flex flex-col justify-between gap-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-lg font-extrabold text-emerald-950">{{ $bloque['etiqueta'] }}</span>
                                        <span class="block text-xs font-semibold text-emerald-700">● Disponible (40 min)</span>
                                    </div>
                                    <span
                                        class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase">Libre</span>
                                </div>

                                <div class="flex flex-wrap gap-2 pt-1">
                                    <button type="button" @click="abrirModalAgendar('{{ $bloque['hora_inicio'] }}')"
                                        class="flex-1 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold py-2 px-3 rounded-xl transition">
                                        + Agendar aquí
                                    </button>
                                    <button type="button"
                                        @click="abrirModalBloquear('{{ $bloque['hora_inicio'] }}', '{{ $bloque['etiqueta'] }}')"
                                        class="bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-semibold py-2 px-3 rounded-xl transition">
                                        Bloquear turno
                                    </button>
                                </div>
                            </div>

                        @elseif($estado === 'ocupado' && $cita)
                            <!-- BLOQUE CON CITA ACTIVA -->
                            @php
                                $borde = match ($cita->estado) {
                                    'reservada' => 'border-amber-300 bg-amber-50/40',
                                    'confirmada' => 'border-blue-300 bg-blue-50/40',
                                    'atendida' => 'border-slate-300 bg-white',
                                    'no_show' => 'border-red-300 bg-red-50/40',
                                    default => 'border-slate-200 bg-white',
                                };
                                $badge = match ($cita->estado) {
                                    'reservada' => 'bg-amber-100 text-amber-800',
                                    'confirmada' => 'bg-emerald-100 text-emerald-800',
                                    'atendida' => 'bg-blue-100 text-blue-800',
                                    'no_show' => 'bg-red-100 text-red-800',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                                $mensajeWsp = "Hola {$cita->paciente->nombres}, te recordamos tu cita en el Área de Psicología del IESTP Túpac Amaru el día {$cita->fecha->format('d/m/Y')} a las " . substr($cita->hora_inicio, 0, 5) . " (Modalidad: {$cita->modalidad}).";
                            @endphp
                            <div class="border-2 {{ $borde }} rounded-2xl p-4 flex flex-col justify-between gap-3 shadow-sm">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <span class="text-lg font-extrabold text-slate-900">{{ $bloque['etiqueta'] }}</span>
                                        <p class="font-bold text-sm text-slate-900 mt-0.5">{{ $cita->paciente->nombre_completo }}</p>
                                        <p class="text-xs text-slate-500">
                                            DNI: {{ $cita->paciente->dni }} ·
                                            {{ str_replace('_', ' ', $cita->paciente->tipo_paciente) }} ·
                                            <strong class="text-slate-700">{{ ucfirst($cita->modalidad) }}</strong>
                                        </p>
                                        @if($cita->motivo_consulta)
                                            <p class="text-xs text-slate-600 mt-1">Motivo: {{ $cita->motivo_consulta }}</p>
                                        @endif
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $badge }}">
                                        {{ str_replace('_', ' ', $cita->estado) }}
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5 pt-2 border-t border-slate-200/70">
                                    @if($cita->paciente->celular && in_array($cita->estado, ['reservada', 'confirmada'], true))
                                        <a href="https://wa.me/51{{ $cita->paciente->celular }}?text={{ urlencode($mensajeWsp) }}"
                                            target="_blank" rel="noopener"
                                            class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-2.5 py-1.5 rounded-lg text-xs font-semibold">
                                            WhatsApp
                                        </a>
                                    @endif

                                    @if($cita->estado === 'reservada')
                                        <button type="button"
                                            @click="abrirModalConfirmar({{ $cita->id }}, '{{ $cita->modalidad }}', '{{ $cita->enlace_virtual }}')"
                                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                            Confirmar
                                        </button>
                                    @endif

                                    @if($cita->estado === 'confirmada')
                                        <a href="{{ route('psicologo.fichas.show', ['paciente' => $cita->paciente_id, 'cita_id' => $cita->id]) }}"
                                            class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                            Atender (Ficha)
                                        </a>
                                    @endif

                                    @if($cita->estado === 'atendida')
                                        <a href="{{ route('psicologo.fichas.show', $cita->paciente_id) }}"
                                            class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                            Ver Ficha Clínica
                                        </a>
                                    @endif

                                    @if(in_array($cita->estado, ['reservada', 'confirmada'], true))
                                        <form method="POST" action="{{ route('psicologo.agenda.noshow', $cita) }}" class="inline"
                                            onsubmit="return confirm('¿Marcar inasistencia (No-Show)?');">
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
                                </div>
                            </div>

                        @elseif($estado === 'bloqueado')
                            <!-- BLOQUE BLOQUEADO POR EXCEPCIÓN -->
                            <div class="bg-red-50/60 border border-red-200 rounded-2xl p-4 flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-lg font-extrabold text-red-900">{{ $bloque['etiqueta'] }}</span>
                                    <p class="text-xs font-semibold text-red-700 mt-0.5">Bloqueado:
                                        {{ $exc?->motivo ?? 'No disponible' }}</p>
                                </div>
                                @if($exc && $exc->hora_inicio)
                                    <form method="POST" action="{{ route('psicologo.disponibilidad.excepciones.destroy', $exc) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-white border border-red-300 text-red-700 hover:bg-red-100 text-xs font-semibold px-3 py-1.5 rounded-xl">
                                            Desbloquear
                                        </button>
                                    </form>
                                @endif
                            </div>

                        @else
                            <!-- BLOQUE PASADO O TOPE ALCANZADO -->
                            <div
                                class="bg-slate-100 border border-slate-200 rounded-2xl p-4 flex items-center justify-between opacity-70">
                                <div>
                                    <span class="text-lg font-bold text-slate-600">{{ $bloque['etiqueta'] }}</span>
                                    <p class="text-xs text-slate-500">
                                        {{ $estado === 'tope_alcanzado' ? 'Límite de 6 citas alcanzado (RN1)' : 'Horario pasado (RN03)' }}
                                    </p>
                                </div>
                                <span
                                    class="px-2.5 py-1 rounded-full bg-slate-200 text-slate-600 text-xs font-bold uppercase">Cerrado</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Historial de Canceladas / Reprogramadas del día (separado para no confundir la agenda) -->
        @if($citasHistoricas->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3" x-data="{ verHist: false }">
                <button type="button" @click="verHist = !verHist"
                    class="text-xs font-bold uppercase text-slate-600 hover:text-slate-900 flex items-center gap-2">
                    <span>Movimientos Cancelados / Reprogramados de esta fecha ({{ $citasHistoricas->count() }})</span>
                    <span x-text="verHist ? '▲' : '▼'"></span>
                </button>

                <div x-show="verHist" x-cloak class="divide-y divide-slate-100 text-xs pt-2">
                    @foreach($citasHistoricas as $hist)
                        <div class="py-2 flex flex-wrap items-center justify-between gap-2 text-slate-600">
                            <div>
                                <strong class="text-slate-800">{{ substr($hist->hora_inicio, 0, 5) }} -
                                    {{ substr($hist->hora_fin, 0, 5) }}</strong> ·
                                {{ $hist->paciente->nombre_completo }} ({{ $hist->paciente->dni }})
                                @if($hist->motivo_cancelacion)
                                    <span class="text-slate-500">· {{ $hist->motivo_cancelacion }}</span>
                                @endif
                            </div>
                            <span
                                class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-700 font-bold uppercase">{{ $hist->estado }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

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

        <!-- MODAL: Bloquear Fecha o Turno Puntual -->
        <div x-show="modalBloquear" x-cloak class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
            <div @click.away="modalBloquear = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
                <h2 class="text-lg font-bold text-slate-900">Bloquear Horario</h2>
                <p class="text-xs text-slate-600">
                    Fecha: <strong>{{ $fechaCarbon->format('d/m/Y') }}</strong> · Turno: <strong
                        x-text="bloquearEtiqueta"></strong>
                </p>
                <form method="POST" action="{{ route('psicologo.disponibilidad.excepciones.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="fecha" value="{{ $fecha }}">
                    <input type="hidden" name="hora_inicio" x-model="bloquearHora">

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Motivo del Bloqueo
                            *</label>
                        <input type="text" name="motivo" required maxlength="150"
                            placeholder="Ej. Reunión académica / Taller externo"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="modalBloquear = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600">Cancelar</button>
                        <button type="submit"
                            class="px-4 py-2 bg-red-700 hover:bg-red-800 text-white text-xs font-semibold rounded-xl">Confirmar
                            Bloqueo</button>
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
                modalBloquear: false,
                modalConfirmar: false,
                modalCancelar: false,
                citaIdActiva: null,
                confirmarModalidad: 'presencial',
                confirmarEnlace: '',

                bloquearHora: '',
                bloquearEtiqueta: '',

                psicologoId: {{ $psicologo->id }},
                agendarFecha: '{{ $fecha }}',
                agendarModalidad: 'presencial',
                agendarHora: '',
                agendarBloques: @json($disponibilidadFecha['bloques']),
                agendarMensaje: @json($disponibilidadFecha['disponible_dia'] ? '' : $disponibilidadFecha['mensaje']),

                abrirModalAgendar(horaPreseleccionada = '') {
                    this.agendarFecha = '{{ $fecha }}';
                    this.modalAgendar = true;
                    this.cargarBloques(horaPreseleccionada);
                },

                abrirModalBloquear(hora, etiqueta) {
                    this.bloquearHora = hora;
                    this.bloquearEtiqueta = etiqueta;
                    this.modalBloquear = true;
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

                async cargarBloques(horaPreseleccionada = '') {
                    if (!this.agendarFecha) return;
                    this.agendarHora = '';
                    const res = await fetch(`{{ route('citas.bloques') }}?psicologo_id=${this.psicologoId}&fecha=${this.agendarFecha}`);
                    const data = await res.json();
                    this.agendarBloques = data.bloques ?? [];
                    this.agendarMensaje = data.disponible_dia ? '' : (data.mensaje ?? '');
                    if (horaPreseleccionada) {
                        this.agendarHora = horaPreseleccionada;
                    }
                }
            }
        }
    </script>
@endsection
@extends('layouts.app')

@section('titulo', 'Actividades Grupales')

@section('contenido')
    <div class="space-y-6" x-data="grupalesApp()">

        <!-- Encabezado -->
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Bitácora de Actividades Grupales</h1>
            <p class="text-sm text-slate-500">Registro de charlas, talleres y orientaciones colectivas (RF-06 / RF-24 /
                RN2).</p>
        </div>

        <!-- Tarjetas de Resumen -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-slate-500 uppercase">Total Actividades</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $resumen['total_actividades'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-slate-500 uppercase">Asistentes Alcanzados</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $resumen['total_asistentes'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-slate-500 uppercase">Charlas</p>
                <p class="text-2xl font-bold text-blue-700 mt-1">{{ $resumen['charlas'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-slate-500 uppercase">Talleres</p>
                <p class="text-2xl font-bold text-purple-700 mt-1">{{ $resumen['talleres'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm col-span-2 lg:col-span-1">
                <p class="text-[11px] font-semibold text-slate-500 uppercase">Orientaciones</p>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ $resumen['orientaciones'] }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Columna Izquierda: Formulario de Nueva Actividad -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm h-fit">
                <h2 class="text-base font-bold text-slate-900 mb-4">Registrar Intervención Grupal</h2>

                @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3 space-y-1">
                        @foreach($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('psicologo.grupales.store') }}" class="space-y-3.5"
                    x-data="{ mod: @json(old('modalidad', 'presencial')) }">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Tipo de Actividad (RN2)
                            *</label>
                        <select name="tipo_actividad" required
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white outline-none focus:ring-2 focus:ring-red-700">
                            <option value="charla" @selected(old('tipo_actividad') === 'charla')>Charla</option>
                            <option value="taller" @selected(old('tipo_actividad') === 'taller')>Taller</option>
                            <option value="orientacion" @selected(old('tipo_actividad') === 'orientacion')>Orientación
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Título o Tema *</label>
                        <input type="text" name="titulo" value="{{ old('titulo') }}" required maxlength="150"
                            placeholder="Ej. Manejo del estrés ante evaluaciones"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Fecha *</label>
                            <input type="date" name="fecha" value="{{ old('fecha', today()->toDateString()) }}" required
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">N° Asistentes *</label>
                            <input type="number" name="cantidad_asistentes" value="{{ old('cantidad_asistentes', 15) }}"
                                min="1" required
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Programa /
                                Carrera</label>
                            <input type="text" name="carrera" value="{{ old('carrera') }}"
                                placeholder="Ej. Contabilidad / Todos"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Ciclo</label>
                            <input type="text" name="ciclo" value="{{ old('ciclo') }}" placeholder="Ej. II Ciclo / CBT"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Modalidad *</label>
                        <select name="modalidad" x-model="mod"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                            <option value="presencial">Presencial</option>
                            <option value="virtual">Virtual</option>
                        </select>
                    </div>

                    <div x-show="mod === 'virtual'" x-cloak>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Enlace Virtual
                            (RF-26)</label>
                        <input type="url" name="enlace_virtual" value="{{ old('enlace_virtual') }}"
                            placeholder="https://meet.google.com/..."
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Descripción</label>
                        <textarea name="descripcion" rows="2" placeholder="Resumen de la dinámica realizada..."
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">{{ old('descripcion') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Resultados
                            Observados</label>
                        <textarea name="resultado_observado" rows="2"
                            placeholder="Participación, acuerdos o hallazgos grupales..."
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">{{ old('resultado_observado') }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full bg-red-700 hover:bg-red-800 text-white text-sm font-semibold py-2.5 rounded-xl transition shadow-sm">
                        Guardar en Bitácora
                    </button>
                </form>
            </div>

            <!-- Columna Derecha: Filtros y Bitácora -->
            <div class="lg:col-span-2 space-y-4">
                <form method="GET" action="{{ route('psicologo.grupales.index') }}"
                    class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-wrap gap-2.5 text-sm">
                    <input type="text" name="buscar" value="{{ $busqueda }}" placeholder="Buscar por título o carrera..."
                        class="flex-1 min-w-[180px] px-3 py-2 border border-slate-300 rounded-xl outline-none focus:ring-2 focus:ring-red-700">
                    <select name="tipo_actividad" class="px-3 py-2 border border-slate-300 rounded-xl bg-white">
                        <option value="">Todos los tipos</option>
                        <option value="charla" @selected($tipo === 'charla')>Charla</option>
                        <option value="taller" @selected($tipo === 'taller')>Taller</option>
                        <option value="orientacion" @selected($tipo === 'orientacion')>Orientación</option>
                    </select>
                    <input type="date" name="desde" value="{{ $desde }}"
                        class="px-2.5 py-2 border border-slate-300 rounded-xl text-xs">
                    <input type="date" name="hasta" value="{{ $hasta }}"
                        class="px-2.5 py-2 border border-slate-300 rounded-xl text-xs">
                    <button type="submit"
                        class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2 rounded-xl">Filtrar</button>
                    @if($busqueda || $tipo || $desde || $hasta)
                        <a href="{{ route('psicologo.grupales.index') }}"
                            class="px-3 py-2 text-xs text-slate-600 hover:text-slate-900">Limpiar</a>
                    @endif
                </form>

                <div class="space-y-3">
                    @forelse($actividades as $act)
                        @php
                            $badgeTipo = match ($act->tipo_actividad) {
                                'charla' => 'bg-blue-100 text-blue-800',
                                'taller' => 'bg-purple-100 text-purple-800',
                                'orientacion' => 'bg-amber-100 text-amber-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-2">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $badgeTipo }}">
                                            {{ $act->tipo_actividad }}
                                        </span>
                                        <span
                                            class="text-xs font-semibold text-slate-500">{{ $act->fecha->format('d/m/Y') }}</span>
                                        <span class="text-xs bg-slate-100 text-slate-700 px-2 py-0.5 rounded">
                                            {{ ucfirst($act->modalidad) }}
                                        </span>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-900">{{ $act->titulo }}</h3>
                                    <p class="text-xs text-slate-500">
                                        {{ $act->carrera ?? 'Público General' }} {{ $act->ciclo ? "· {$act->ciclo}" : '' }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <span class="text-xl font-bold text-emerald-700">{{ $act->cantidad_asistentes }}</span>
                                    <span class="text-[11px] text-slate-500 block">asistentes</span>
                                </div>
                            </div>

                            @if($act->descripcion)
                                <p class="text-xs text-slate-600"><strong>Descripción:</strong> {{ $act->descripcion }}</p>
                            @endif
                            @if($act->resultado_observado)
                                <p class="text-xs text-slate-700"><strong>Resultados:</strong> {{ $act->resultado_observado }}</p>
                            @endif
                            @if($act->enlace_virtual)
                                <p class="text-xs"><a href="{{ $act->enlace_virtual }}" target="_blank" rel="noopener"
                                        class="text-indigo-700 underline">Enlace virtual de la sesión</a></p>
                            @endif

                            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                                <button type="button" @click="abrirEditar(@js($act))"
                                    class="text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-800 px-3 py-1.5 rounded-lg">
                                    Editar
                                </button>
                                <form method="POST" action="{{ route('psicologo.grupales.destroy', $act) }}"
                                    onsubmit="return confirm('¿Eliminar esta actividad de la bitácora?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-xs font-semibold bg-red-50 hover:bg-red-100 text-red-700 px-3 py-1.5 rounded-lg">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                            No hay actividades grupales registradas aún.
                        </div>
                    @endforelse
                </div>

                <div>
                    {{ $actividades->links() }}
                </div>
            </div>

        </div>

        <!-- MODAL EDITAR ACTIVIDAD -->
        <div x-show="modalEditar" x-cloak class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
            <div @click.away="modalEditar = false"
                class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-lg font-bold text-slate-900">Editar Actividad Grupal</h2>
                    <button type="button" @click="modalEditar = false"
                        class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
                </div>

                <form method="POST" :action="`{{ url('/psicologo/grupales') }}/${editForm.id}`" class="space-y-3.5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Tipo de Actividad *</label>
                        <select name="tipo_actividad" x-model="editForm.tipo_actividad" required
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                            <option value="charla">Charla</option>
                            <option value="taller">Taller</option>
                            <option value="orientacion">Orientación</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Título *</label>
                        <input type="text" name="titulo" x-model="editForm.titulo" required maxlength="150"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Fecha *</label>
                            <input type="date" name="fecha" x-model="editForm.fecha" required
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Asistentes *</label>
                            <input type="number" name="cantidad_asistentes" x-model="editForm.cantidad_asistentes" min="1"
                                required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Carrera</label>
                            <input type="text" name="carrera" x-model="editForm.carrera"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Ciclo</label>
                            <input type="text" name="ciclo" x-model="editForm.ciclo"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Modalidad *</label>
                        <select name="modalidad" x-model="editForm.modalidad"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                            <option value="presencial">Presencial</option>
                            <option value="virtual">Virtual</option>
                        </select>
                    </div>

                    <div x-show="editForm.modalidad === 'virtual'">
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Enlace Virtual</label>
                        <input type="url" name="enlace_virtual" x-model="editForm.enlace_virtual"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Descripción</label>
                        <textarea name="descripcion" x-model="editForm.descripcion" rows="2"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Resultados
                            Observados</label>
                        <textarea name="resultado_observado" x-model="editForm.resultado_observado" rows="2"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalEditar = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600">Cancelar</button>
                        <button type="submit"
                            class="px-5 py-2 bg-red-700 hover:bg-red-800 text-white text-xs font-semibold rounded-xl">Guardar
                            Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function grupalesApp() {
            return {
                modalEditar: false,
                editForm: {
                    id: null,
                    tipo_actividad: 'charla',
                    titulo: '',
                    fecha: '',
                    cantidad_asistentes: 1,
                    carrera: '',
                    ciclo: '',
                    modalidad: 'presencial',
                    enlace_virtual: '',
                    descripcion: '',
                    resultado_observado: ''
                },

                abrirEditar(act) {
                    this.editForm = {
                        id: act.id,
                        tipo_actividad: act.tipo_actividad,
                        titulo: act.titulo,
                        fecha: (act.fecha || '').substring(0, 10),
                        cantidad_asistentes: act.cantidad_asistentes,
                        carrera: act.carrera || '',
                        ciclo: act.ciclo || '',
                        modalidad: act.modalidad,
                        enlace_virtual: act.enlace_virtual || '',
                        descripcion: act.descripcion || '',
                        resultado_observado: act.resultado_observado || ''
                    };
                    this.modalEditar = true;
                }
            }
        }
    </script>
@endsection
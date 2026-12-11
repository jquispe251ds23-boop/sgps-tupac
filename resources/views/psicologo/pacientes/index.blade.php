@extends('layouts.app')

@section('titulo', 'Gestión de Pacientes')

@section('contenido')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Directorio de Pacientes</h1>
                <p class="text-sm text-slate-500">Estudiantes de carrera, CBT, docentes y familiares autorizados
                    (RF04–RF07).</p>
            </div>
            <a href="{{ route('psicologo.pacientes.create') }}"
                class="inline-flex items-center justify-center bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                + Registro Rápido de Paciente
            </a>
        </div>

        <!-- Buscador y Filtro -->
        <form method="GET" action="{{ route('psicologo.pacientes.index') }}"
            class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex flex-wrap gap-3">
            <input type="text" name="buscar" value="{{ $busqueda }}" placeholder="Buscar por DNI, apellidos o nombres..."
                class="flex-1 min-w-[220px] px-3.5 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
            <select name="tipo_paciente" class="px-3.5 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                <option value="">Todos los tipos</option>
                <option value="estudiante_carrera" @selected($tipo === 'estudiante_carrera')>Estudiante Carrera</option>
                <option value="estudiante_cbt" @selected($tipo === 'estudiante_cbt')>Estudiante CBT</option>
                <option value="docente" @selected($tipo === 'docente')>Docente</option>
                <option value="familiar" @selected($tipo === 'familiar')>Familiar</option>
            </select>
            <button type="submit"
                class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2 rounded-xl">Buscar</button>
            @if($busqueda !== '' || $tipo !== '')
                <a href="{{ route('psicologo.pacientes.index') }}"
                    class="px-4 py-2 text-sm text-slate-600 hover:text-slate-900">Limpiar</a>
            @endif
        </form>

        <!-- Tabla de Pacientes -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">DNI</th>
                        <th class="px-5 py-3">Paciente</th>
                        <th class="px-5 py-3">Tipo</th>
                        <th class="px-5 py-3">Carrera / Referencia</th>
                        <th class="px-5 py-3">Contacto</th>
                        <th class="px-5 py-3 text-center">Citas</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pacientes as $p)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-mono font-semibold text-slate-900">{{ $p->dni }}</td>
                            <td class="px-5 py-3">
                                <div class="font-semibold text-slate-900">{{ $p->apellidos }}, {{ $p->nombres }}</div>
                                <div class="text-xs text-slate-500">{{ $p->correo ?? 'Sin correo' }}</div>
                            </td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700">
                                    {{ str_replace('_', ' ', $p->tipo_paciente) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-slate-600">
                                @if($p->tipo_paciente === 'familiar')
                                    <span>{{ $p->parentesco_referencia ?? 'Familiar' }}</span>
                                @else
                                    <span>{{ $p->carrera ?? '—' }}</span>
                                    <span class="text-xs text-slate-400 block">{{ $p->ciclo }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                @if($p->celular)
                                    <a href="https://wa.me/51{{ $p->celular }}?text={{ urlencode('Hola ' . $p->nombres . ', te saluda el Área de Psicología del IESTP Túpac Amaru.') }}"
                                        target="_blank" rel="noopener"
                                        class="inline-flex items-center gap-1 text-emerald-700 hover:underline font-medium text-xs">
                                        WhatsApp ({{ $p->celular }})
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">Sin celular</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-center font-semibold text-slate-700">{{ $p->citas_count }}</td>
                            <td class="px-5 py-3 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('psicologo.fichas.show', $p) }}"
                                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                    Ficha
                                </a>
                                <a href="{{ route('psicologo.pacientes.edit', $p) }}"
                                    class="inline-block bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold px-3 py-1.5 rounded-lg">
                                    Editar
                                </a>
                                @if($p->citas_count === 0)
                                    <form method="POST" action="{{ route('psicologo.pacientes.destroy', $p) }}" class="inline"
                                        onsubmit="return confirm('¿Seguro que deseas eliminar este paciente?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold px-3 py-1.5 rounded-lg">
                                            Eliminar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500">No hay pacientes registrados con ese
                                criterio.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $pacientes->links() }}
        </div>
    </div>
@endsection
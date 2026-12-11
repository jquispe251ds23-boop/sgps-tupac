@extends('layouts.app')

@section('titulo', 'Padrón Institucional CSV')

@section('contenido')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Padrón Institucional (Estudiantes y Docentes)</h1>
                <p class="text-sm text-slate-500">Carga semestral vía archivo CSV para autocompletar registros por DNI en
                    menos de 2 segundos.</p>
            </div>
            <a href="{{ route('psicologo.padron.plantilla') }}"
                class="inline-flex items-center justify-center bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                Descargar Plantilla CSV
            </a>
        </div>

        <!-- Formulario de Importación CSV -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="font-bold text-slate-900 text-sm mb-3">Subir o Actualizar Padrón desde CSV</h2>

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg p-3">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('psicologo.padron.importar') }}" enctype="multipart/form-data"
                class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                @csrf
                <input type="file" name="archivo_csv" accept=".csv,.txt" required
                    class="flex-1 w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 border border-slate-300 rounded-xl p-1.5">
                <button type="submit"
                    class="bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition w-full sm:w-auto">
                    Importar Padrón CSV
                </button>
            </form>
            <p class="text-xs text-slate-500 mt-2">
                Columnas esperadas:
                <code>dni;nombres;apellidos;tipo_perfil;carrera;ciclo;celular;correo_institucional</code>.
                Valores válidos para <code>tipo_perfil</code>: <code>estudiante_carrera</code>, <code>estudiante_cbt</code>,
                <code>docente</code>.
            </p>
        </div>

        <!-- Buscador -->
        <form method="GET" action="{{ route('psicologo.padron.index') }}"
            class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex flex-wrap gap-3">
            <input type="text" name="buscar" value="{{ $busqueda }}"
                placeholder="Buscar por DNI, apellidos, nombres o carrera..."
                class="flex-1 min-w-[220px] px-3.5 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
            <select name="tipo_perfil" class="px-3.5 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                <option value="">Todos los perfiles</option>
                <option value="estudiante_carrera" @selected($tipo === 'estudiante_carrera')>Estudiante Carrera</option>
                <option value="estudiante_cbt" @selected($tipo === 'estudiante_cbt')>Estudiante CBT</option>
                <option value="docente" @selected($tipo === 'docente')>Docente</option>
            </select>
            <button type="submit"
                class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2 rounded-xl">Buscar</button>
            @if($busqueda !== '' || $tipo !== '')
                <a href="{{ route('psicologo.padron.index') }}"
                    class="px-4 py-2 text-sm text-slate-600 hover:text-slate-900">Limpiar</a>
            @endif
        </form>

        <!-- Tabla de Padrón -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">DNI</th>
                        <th class="px-5 py-3">Apellidos y Nombres</th>
                        <th class="px-5 py-3">Perfil</th>
                        <th class="px-5 py-3">Carrera / Área</th>
                        <th class="px-5 py-3">Ciclo</th>
                        <th class="px-5 py-3">Celular</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($registros as $reg)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-mono font-semibold text-slate-900">{{ $reg->dni }}</td>
                            <td class="px-5 py-3 font-medium text-slate-900">{{ $reg->apellidos }}, {{ $reg->nombres }}</td>
                            <td class="px-5 py-3">
                                <span
                                    class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-medium">{{ $reg->tipo_perfil }}</span>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $reg->carrera ?? '—' }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $reg->ciclo ?? '—' }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $reg->celular ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">No se encontraron registros en el
                                padrón.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $registros->links() }}
        </div>
    </div>
@endsection
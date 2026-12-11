@extends('layouts.app')

@section('titulo', 'Gestión de Usuarios')

@section('contenido')
    <div class="space-y-6" x-data="{ modalClave: false, userId: null, userName: '' }">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">Gestión de Usuarios y Roles (RBAC)</h1>
            <p class="text-sm text-slate-500">Activa o desactiva cuentas mediante borrado lógico sin perder historial
                (HU-02).</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3 space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Filtros -->
        <form method="GET" action="{{ route('psicologo.usuarios.index') }}"
            class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-wrap gap-3 text-sm">
            <input type="text" name="buscar" value="{{ $busqueda }}" placeholder="Buscar por nombre o correo..."
                class="flex-1 min-w-[200px] px-3.5 py-2 border border-slate-300 rounded-xl outline-none focus:ring-2 focus:ring-red-700">
            <select name="rol" class="px-3.5 py-2 border border-slate-300 rounded-xl bg-white">
                <option value="">Todos los roles</option>
                <option value="psicologo" @selected($rol === 'psicologo')>Psicólogo</option>
                <option value="docente" @selected($rol === 'docente')>Docente</option>
                <option value="estudiante" @selected($rol === 'estudiante')>Estudiante</option>
            </select>
            <select name="activo" class="px-3.5 py-2 border border-slate-300 rounded-xl bg-white">
                <option value="">Todos los estados</option>
                <option value="1" @selected($estado === '1')>Activos</option>
                <option value="0" @selected($estado === '0')>Inactivos</option>
            </select>
            <button type="submit"
                class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2 rounded-xl">Buscar</button>
            @if($busqueda !== '' || $rol !== '' || $estado !== '')
                <a href="{{ route('psicologo.usuarios.index') }}"
                    class="px-3 py-2 text-xs text-slate-600 hover:text-slate-900">Limpiar</a>
            @endif
        </form>

        <!-- Tabla de Usuarios -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Usuario</th>
                        <th class="px-5 py-3">DNI Vinculado</th>
                        <th class="px-5 py-3">Rol (RBAC)</th>
                        <th class="px-5 py-3">Estado</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($usuarios as $u)
                        <tr class="hover:bg-slate-50 {{ !$u->activo ? 'opacity-65 bg-slate-50' : '' }}">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $u->name }}</div>
                                <div class="text-xs text-slate-500">{{ $u->email }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-700">
                                {{ $u->psicologo?->dni ?? $u->paciente?->dni ?? '—' }}
                            </td>
                            <td class="px-5 py-3.5">
                                @if($u->id === auth()->id())
                                    <span
                                        class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold uppercase">{{ $u->rol }}
                                        (Tú)</span>
                                @else
                                    <form method="POST" action="{{ route('psicologo.usuarios.rol', $u) }}"
                                        class="inline-flex items-center gap-1.5">
                                        @csrf
                                        @method('PUT')
                                        <select name="rol" class="px-2 py-1 border border-slate-300 rounded-lg text-xs bg-white">
                                            <option value="estudiante" @selected($u->rol === 'estudiante')>Estudiante</option>
                                            <option value="docente" @selected($u->rol === 'docente')>Docente</option>
                                            <option value="psicologo" @selected($u->rol === 'psicologo')>Psicólogo</option>
                                        </select>
                                        <button type="submit"
                                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-2 py-1 rounded-lg">
                                            Aplicar
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $u->activo ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $u->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1.5">
                                <button type="button"
                                    @click="modalClave = true; userId = {{ $u->id }}; userName = @js($u->name)"
                                    class="bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                    Clave
                                </button>

                                @if($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('psicologo.usuarios.toggle', $u) }}" class="inline"
                                        onsubmit="return confirm('¿Confirmas cambiar el estado de acceso de este usuario?');">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                            class="text-xs font-semibold px-2.5 py-1.5 rounded-lg {{ $u->activo ? 'bg-red-50 hover:bg-red-100 text-red-700' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}">
                                            {{ $u->activo ? 'Desactivar' : 'Reactivar' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-500">No se encontraron usuarios.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $usuarios->links() }}
        </div>

        <!-- Modal Restablecer Contraseña -->
        <div x-show="modalClave" x-cloak class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
            <div @click.away="modalClave = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
                <h2 class="text-lg font-bold text-slate-900">Restablecer Contraseña</h2>
                <p class="text-xs text-slate-600">Asignando nueva contraseña para: <strong x-text="userName"></strong></p>

                <form method="POST" :action="`{{ url('/psicologo/usuarios') }}/${userId}/clave`" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nueva Contraseña (mín. 8)
                            *</label>
                        <input type="password" name="password" minlength="8" required
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Confirmar Contraseña
                            *</label>
                        <input type="password" name="password_confirmation" minlength="8" required
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalClave = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600">Cancelar</button>
                        <button type="submit"
                            class="px-4 py-2 bg-red-700 hover:bg-red-800 text-white text-xs font-semibold rounded-xl">Guardar
                            Clave</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('titulo', 'Auditoría de Eventos')

@section('contenido')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Bitácora de Auditoría Inmutable</h1>
                <p class="text-sm text-slate-500">Registro cronológico de accesos, reservas, cambios de estado y consultas
                    clínicas (Ley N° 29733).</p>
            </div>
            <a href="{{ route('psicologo.reportes.index') }}"
                class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2.5 rounded-xl">
                ← Volver a Reportes
            </a>
        </div>

        <form method="GET" action="{{ route('psicologo.auditoria') }}"
            class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-wrap gap-3 text-sm">
            <input type="text" name="accion" value="{{ $accion }}"
                placeholder="Filtrar por acción (ej. FICHA, CITA, LOGIN)..."
                class="flex-1 min-w-[220px] px-3.5 py-2 border border-slate-300 rounded-xl outline-none focus:ring-2 focus:ring-red-700">
            <button type="submit"
                class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2 rounded-xl">Filtrar</button>
            @if($accion !== '')
                <a href="{{ route('psicologo.auditoria') }}"
                    class="px-3 py-2 text-xs text-slate-600 hover:text-slate-900">Limpiar</a>
            @endif
        </form>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Fecha y Hora</th>
                        <th class="px-4 py-3">Usuario</th>
                        <th class="px-4 py-3">Acción</th>
                        <th class="px-4 py-3">Entidad</th>
                        <th class="px-4 py-3">Detalle</th>
                        <th class="px-4 py-3">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($eventos as $ev)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 whitespace-nowrap font-mono text-xs text-slate-600">
                                {{ $ev->created_at?->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="px-4 py-3 text-xs font-medium text-slate-900">
                                {{ $ev->user?->name ?? 'Público / Sistema' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 font-mono text-[11px] font-bold">
                                    {{ $ev->accion }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $ev->entidad }}
                                {{ $ev->entidad_id ? "#{$ev->entidad_id}" : '' }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $ev->detalle }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-400">{{ $ev->ip_address }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">No hay eventos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $eventos->links() }}
        </div>
    </div>
@endsection
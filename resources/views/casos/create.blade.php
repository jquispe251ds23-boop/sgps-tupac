@extends('layouts.app')

@section('titulo', 'Reportar o Derivar Caso')

@section('contenido')
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <span
                class="text-[11px] font-bold uppercase text-red-700 bg-red-50 border border-red-200 px-2.5 py-0.5 rounded-full">
                Canal Confidencial · Ley N° 29733
            </span>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-2">Reportar o Derivar un Caso de Apoyo</h1>
            <p class="text-sm text-slate-600 mt-1">
                Si eres <strong>estudiante</strong>, <strong>docente</strong> o <strong>familiar/apoderado</strong> y
                conoces a alguien que atraviesa una situación difícil, compártenos los datos para que el Área de Psicología
                pueda brindarle orientación oportuna.
            </p>

            @if($errors->any())
                <div class="mt-4 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3 space-y-1">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @php
                $tipoDefault = old('tipo_reportante');
                if (!$tipoDefault && $user) {
                    $tipoDefault = $user->esDocente() ? 'docente' : 'estudiante';
                } elseif (!$tipoDefault) {
                    $tipoDefault = 'familiar';
                }
            @endphp

            <form method="POST" action="{{ route('casos.store') }}" class="mt-6 space-y-4">
                @csrf

                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-4">
                    <h2 class="text-xs font-bold uppercase text-slate-700">1. Datos de Quien Reporta</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tu Relación / Perfil *</label>
                            <select name="tipo_reportante" required
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                                <option value="estudiante" @selected($tipoDefault === 'estudiante')>Estudiante / Compañero
                                </option>
                                <option value="docente" @selected($tipoDefault === 'docente')>Docente</option>
                                <option value="familiar" @selected($tipoDefault === 'familiar')>Familiar / Apoderado</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tu Nombre Completo *</label>
                            <input type="text" name="nombre_reportante" value="{{ old('nombre_reportante', $user?->name) }}"
                                required
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white outline-none focus:ring-2 focus:ring-red-700">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tu Celular o Correo</label>
                            <input type="text" name="contacto_reportante"
                                value="{{ old('contacto_reportante', $user?->paciente?->celular ?? $user?->email) }}"
                                placeholder="Para contactarte si es necesario"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white outline-none focus:ring-2 focus:ring-red-700">
                        </div>
                    </div>
                </div>

                <div class="space-y-4 pt-2">
                    <h2 class="text-xs font-bold uppercase text-slate-700">2. Datos de la Persona que Necesita Apoyo</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nombres y Apellidos *</label>
                            <input type="text" name="nombre_afectado" value="{{ old('nombre_afectado') }}" required
                                placeholder="Nombre del estudiante o persona"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">DNI (Opcional - 8
                                dígitos)</label>
                            <input type="text" name="dni_afectado" value="{{ old('dni_afectado') }}" maxlength="8"
                                inputmode="numeric" placeholder="Si lo conoces"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Carrera / Ciclo
                                (Opcional)</label>
                            <input type="text" name="carrera_afectado" value="{{ old('carrera_afectado') }}"
                                placeholder="Ej. Contabilidad - II Ciclo"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Celular de Contacto
                                (Opcional)</label>
                            <input type="text" name="celular_afectado" value="{{ old('celular_afectado') }}"
                                placeholder="984123456"
                                class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Descripción de la Situación *</label>
                        <textarea name="descripcion_caso" rows="4" required
                            placeholder="Cuéntanos brevemente qué observaste o el motivo por el cual solicitas apoyo psicopedagógico..."
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-700">{{ old('descripcion_caso') }}</textarea>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-3 rounded-xl text-sm transition shadow-sm">
                    Enviar Reporte Confidencial al Psicólogo
                </button>
            </form>
        </div>

        <!-- Si el usuario está autenticado, ve el estado de sus derivaciones -->
        @if($user && $misReportes->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
                <h2 class="font-bold text-slate-900 text-base">Casos Reportados por Ti</h2>
                <div class="space-y-2.5">
                    @foreach($misReportes as $rep)
                        <div
                            class="p-3.5 rounded-xl border border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <div>
                                <p class="font-bold text-slate-900 text-sm">{{ $rep->nombre_afectado }}</p>
                                <p class="text-slate-600">{{ Str::limit($rep->descripcion_caso, 110) }}</p>
                                <p class="text-slate-400 mt-0.5">Enviado el {{ $rep->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <span
                                class="px-2.5 py-1 rounded-full font-bold uppercase self-start sm:self-center
                                        {{ $rep->estado === 'atendido' ? 'bg-emerald-100 text-emerald-800' : ($rep->estado === 'en_revision' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                {{ str_replace('_', ' ', $rep->estado) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
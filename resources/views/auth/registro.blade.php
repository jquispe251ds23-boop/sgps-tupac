@extends('layouts.app')

@section('titulo', 'Registro de Cuenta')

@section('contenido')
    <div class="max-w-xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8" x-data="registroForm()">

        <div class="mb-6">
            <h1 class="text-xl font-bold text-slate-900">Crear Cuenta (Estudiantes y Docentes)</h1>
            <p class="text-sm text-slate-500">Ingresa tu DNI de 8 dígitos para verificar tus datos en el padrón
                institucional.</p>
        </div>

        @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3.5 space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('registro.post') }}" class="space-y-4">
            @csrf

            <!-- DNI + Botón de Búsqueda en Padrón -->
            <div>
                <label for="dni" class="block text-xs font-semibold text-slate-700 uppercase mb-1">DNI (8 dígitos) *</label>
                <div class="flex gap-2">
                    <input id="dni" type="text" name="dni" x-model="dni" maxlength="8" inputmode="numeric" required
                        placeholder="Ej. 74889900"
                        class="flex-1 px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
                    <button type="button" @click="buscarDni()" :disabled="cargando"
                        class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl transition disabled:opacity-50">
                        <span x-show="!cargando">Verificar DNI</span>
                        <span x-show="cargando" x-cloak>Buscando...</span>
                    </button>
                </div>
                <p x-show="mensajePadron" x-cloak class="mt-1.5 text-xs font-medium"
                    :class="padronOk ? 'text-emerald-700' : 'text-amber-700'" x-text="mensajePadron"></p>
            </div>

            <!-- Tipo de Perfil -->
            <div>
                <label for="tipo_paciente" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Tipo de Usuario
                    *</label>
                <select id="tipo_paciente" name="tipo_paciente" x-model="tipoPaciente" required
                    class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm bg-white focus:ring-2 focus:ring-red-700 outline-none">
                    <option value="estudiante_carrera">Estudiante de Carrera Profesional</option>
                    <option value="estudiante_cbt">Estudiante del CBT (Ciclo Básico Tecnológico)</option>
                    <option value="docente">Docente del Instituto</option>
                </select>
            </div>

            <!-- Nombres y Apellidos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nombres" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nombres *</label>
                    <input id="nombres" type="text" name="nombres" x-model="nombres" required
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
                </div>
                <div>
                    <label for="apellidos" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Apellidos
                        *</label>
                    <input id="apellidos" type="text" name="apellidos" x-model="apellidos" required
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
                </div>
            </div>

            <!-- Carrera y Ciclo (Dinámico según tipo_paciente) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" x-show="tipoPaciente !== 'estudiante_cbt'">
                <div>
                    <label for="carrera" class="block text-xs font-semibold text-slate-700 uppercase mb-1">
                        <span
                            x-text="tipoPaciente === 'docente' ? 'Programa / Área Académica' : 'Carrera Profesional *'"></span>
                    </label>
                    <input id="carrera" type="text" name="carrera" x-model="carrera"
                        :required="tipoPaciente === 'estudiante_carrera'" placeholder="Ej. Desarrollo de Sistemas"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
                </div>

                <div x-show="tipoPaciente === 'estudiante_carrera'">
                    <label for="ciclo" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Ciclo *</label>
                    <select id="ciclo" name="ciclo" x-model="ciclo" :required="tipoPaciente === 'estudiante_carrera'"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm bg-white focus:ring-2 focus:ring-red-700 outline-none">
                        <option value="">Seleccione...</option>
                        <option value="I Ciclo">I Ciclo</option>
                        <option value="II Ciclo">II Ciclo</option>
                        <option value="III Ciclo">III Ciclo</option>
                        <option value="IV Ciclo">IV Ciclo</option>
                        <option value="V Ciclo">V Ciclo</option>
                        <option value="VI Ciclo">VI Ciclo</option>
                    </select>
                </div>
            </div>

            <!-- Celular y Correo -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="celular" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Celular
                        (WhatsApp) *</label>
                    <input id="celular" type="text" name="celular" value="{{ old('celular') }}" required
                        placeholder="Ej. 984123456"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Correo Electrónico
                        *</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        placeholder="Personal o institucional"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
                </div>
            </div>

            <!-- Contraseña -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Contraseña (mín.
                        8) *</label>
                    <input id="password" type="password" name="password" required minlength="8"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
                </div>
                <div>
                    <label for="password_confirmation"
                        class="block text-xs font-semibold text-slate-700 uppercase mb-1">Confirmar Contraseña *</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
                </div>
            </div>

            <button type="submit"
                class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2.5 rounded-xl text-sm transition shadow-sm">
                Crear Cuenta e Ingresar
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-center text-xs text-slate-600">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="text-red-700 font-semibold hover:underline">Inicia sesión aquí</a>
        </div>
    </div>

    <script>
        function registroForm() {
            return {
                dni: @json(old('dni', '')),
                tipoPaciente: @json(old('tipo_paciente', 'estudiante_carrera')),
                nombres: @json(old('nombres', '')),
                apellidos: @json(old('apellidos', '')),
                carrera: @json(old('carrera', '')),
                ciclo: @json(old('ciclo', '')),
                cargando: false,
                padronOk: false,
                mensajePadron: '',

                async buscarDni() {
                    if (!/^\d{8}$/.test(this.dni)) {
                        this.padronOk = false;
                        this.mensajePadron = 'Ingresa exactamente 8 dígitos numéricos para verificar.';
                        return;
                    }

                    this.cargando = true;
                    this.mensajePadron = '';

                    try {
                        const res = await fetch(`/registro/buscar-dni/${this.dni}`);
                        const data = await res.json();

                        if (res.ok && data.encontrado) {
                            this.nombres = data.nombres ?? '';
                            this.apellidos = data.apellidos ?? '';
                            this.tipoPaciente = data.tipo_perfil ?? 'estudiante_carrera';
                            this.carrera = data.carrera ?? '';
                            this.ciclo = data.ciclo ?? '';
                            this.padronOk = true;
                            this.mensajePadron = 'Datos encontrados en el padrón institucional y autocompletados.';
                        } else {
                            this.padronOk = false;
                            this.mensajePadron = data.mensaje ?? 'DNI no encontrado en el padrón. Completa tus datos manualmente.';
                        }
                    } catch (e) {
                        this.padronOk = false;
                        this.mensajePadron = 'No se pudo consultar el padrón. Completa tus datos manualmente.';
                    } finally {
                        this.cargando = false;
                    }
                }
            }
        }
    </script>
@endsection
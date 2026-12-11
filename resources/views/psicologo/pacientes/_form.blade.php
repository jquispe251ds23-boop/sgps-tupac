@php
    $editando = isset($paciente);
@endphp

<div class="space-y-4" x-data="pacienteForm()">
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3.5 space-y-1">
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- DNI + Búsqueda en Padrón -->
    <div>
        <label for="dni" class="block text-xs font-semibold text-slate-700 uppercase mb-1">DNI (8 dígitos) *</label>
        <div class="flex gap-2">
            <input id="dni" type="text" name="dni" x-model="dni" maxlength="8" inputmode="numeric" required
                class="flex-1 px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
            @if(!$editando)
                <button type="button" @click="buscarEnPadron()" :disabled="cargando"
                    class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl transition disabled:opacity-50">
                    <span x-show="!cargando">Buscar en Padrón</span>
                    <span x-show="cargando" x-cloak>Buscando...</span>
                </button>
            @endif
        </div>
        <p x-show="mensaje" x-cloak class="mt-1.5 text-xs font-medium"
            :class="ok ? 'text-emerald-700' : 'text-amber-700'" x-text="mensaje"></p>
    </div>

    <!-- Tipo de Paciente -->
    <div>
        <label for="tipo_paciente" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Tipo de Paciente
            *</label>
        <select id="tipo_paciente" name="tipo_paciente" x-model="tipoPaciente" required
            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm bg-white focus:ring-2 focus:ring-red-700 outline-none">
            <option value="estudiante_carrera">Estudiante de Carrera Profesional</option>
            <option value="estudiante_cbt">Estudiante del CBT</option>
            <option value="docente">Docente</option>
            <option value="familiar">Familiar / Apoderado</option>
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
            <label for="apellidos" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Apellidos *</label>
            <input id="apellidos" type="text" name="apellidos" x-model="apellidos" required
                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
        </div>
    </div>

    <!-- Carrera y Ciclo (para Estudiante Carrera o Docente) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4"
        x-show="tipoPaciente === 'estudiante_carrera' || tipoPaciente === 'docente'">
        <div>
            <label for="carrera" class="block text-xs font-semibold text-slate-700 uppercase mb-1">
                <span
                    x-text="tipoPaciente === 'docente' ? 'Programa / Área Académica' : 'Carrera Profesional *'"></span>
            </label>
            <input id="carrera" type="text" name="carrera" x-model="carrera"
                :required="tipoPaciente === 'estudiante_carrera'"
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

    <!-- Parentesco (solo para Familiar) -->
    <div x-show="tipoPaciente === 'familiar'">
        <label for="parentesco_referencia" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Parentesco
            y Estudiante de Referencia *</label>
        <input id="parentesco_referencia" type="text" name="parentesco_referencia" x-model="parentesco"
            :required="tipoPaciente === 'familiar'" placeholder="Ej. Madre de Lucía García (IV Sistemas)"
            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
    </div>

    <!-- Celular y Correo -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="celular" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Celular
                (WhatsApp)</label>
            <input id="celular" type="text" name="celular" x-model="celular" placeholder="984123456"
                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
        </div>
        <div>
            <label for="correo" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Correo
                Electrónico</label>
            <input id="correo" type="email" name="correo" x-model="correo" placeholder="opcional@correo.com"
                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 outline-none">
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="{{ route('psicologo.pacientes.index') }}"
            class="px-4 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-900">
            Cancelar
        </a>
        <button type="submit"
            class="bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-6 py-2.5 rounded-xl transition shadow-sm">
            {{ $editando ? 'Guardar Cambios' : 'Registrar Paciente' }}
        </button>
    </div>
</div>

<script>
    function pacienteForm() {
        return {
            dni: @json(old('dni', $paciente->dni ?? '')),
            tipoPaciente: @json(old('tipo_paciente', $paciente->tipo_paciente ?? 'estudiante_carrera')),
            nombres: @json(old('nombres', $paciente->nombres ?? '')),
            apellidos: @json(old('apellidos', $paciente->apellidos ?? '')),
            carrera: @json(old('carrera', $paciente->carrera ?? '')),
            ciclo: @json(old('ciclo', $paciente->ciclo ?? '')),
            parentesco: @json(old('parentesco_referencia', $paciente->parentesco_referencia ?? '')),
            celular: @json(old('celular', $paciente->celular ?? '')),
            correo: @json(old('correo', $paciente->correo ?? '')),
            cargando: false,
            ok: false,
            mensaje: '',

            async buscarEnPadron() {
                if (!/^\d{8}$/.test(this.dni)) {
                    this.ok = false;
                    this.mensaje = 'El DNI debe tener 8 dígitos.';
                    return;
                }
                this.cargando = true;
                this.mensaje = '';
                try {
                    const res = await fetch(`{{ url('/psicologo/padron/buscar-dni') }}/${this.dni}`);
                    const data = await res.json();
                    if (res.ok && data.encontrado) {
                        this.nombres = data.nombres ?? '';
                        this.apellidos = data.apellidos ?? '';
                        this.tipoPaciente = data.tipo_perfil ?? 'estudiante_carrera';
                        this.carrera = data.carrera ?? '';
                        this.ciclo = data.ciclo ?? '';
                        this.celular = data.celular ?? '';
                        this.correo = data.correo_institucional ?? '';
                        this.ok = true;
                        this.mensaje = 'Autocompletado desde el padrón institucional.';
                    } else {
                        this.ok = false;
                        this.mensaje = data.mensaje ?? 'No figura en el padrón. Llénalo manualmente.';
                    }
                } catch (e) {
                    this.ok = false;
                    this.mensaje = 'Error al consultar el padrón.';
                } finally {
                    this.cargando = false;
                }
            }
        }
    }
</script>
@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <div class="space-y-8">

        <section
            class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <span
                    class="inline-block bg-red-50 text-red-700 border border-red-200 text-xs font-semibold px-3 py-1 rounded-full">
                    Bienestar Estudiantil · Servicio Gratuito y Confidencial
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">
                    Sistema de Gestión Psicológica (SGPS)
                </h1>
                <p class="text-sm sm:text-base text-slate-600">
                    Plataforma institucional para la reserva de citas psicopedagógicas, seguimiento clínico confidencial y
                    derivación temprana de casos en el I.E.S.T.P. "Túpac Amaru".
                </p>
            </div>
            <div class="flex flex-wrap gap-3 w-full md:w-auto">
                @auth
                    @if(auth()->user()->esPsicologo())
                        <a href="{{ route('psicologo.agenda.index') }}"
                            class="flex-1 md:flex-none text-center bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                            Ver Agenda del Día
                        </a>
                        <a href="{{ route('psicologo.casos.index') }}"
                            class="flex-1 md:flex-none text-center bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                            Casos Reportados
                        </a>
                    @else
                        <a href="{{ route('citas.reservar') }}"
                            class="flex-1 md:flex-none text-center bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                            Agendar Cita
                        </a>
                        <a href="{{ route('casos.create') }}"
                            class="flex-1 md:flex-none text-center bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                            Reportar Caso
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                        class="flex-1 md:flex-none text-center bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                        Agendar Cita
                    </a>
                    <a href="{{ route('casos.create') }}"
                        class="flex-1 md:flex-none text-center bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                        Reportar Caso
                    </a>
                @endauth
            </div>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Framework Backend</p>
                <p class="text-lg font-bold text-slate-900 mt-1">Laravel {{ app()->version() }}</p>
                <p class="text-xs text-emerald-600 mt-1 font-medium">● PHP {{ PHP_VERSION }} operativo</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Base de Datos Conectada</p>
                <p class="text-lg font-bold text-slate-900 mt-1">
                    {{ \Illuminate\Support\Facades\DB::connection()->getDatabaseName() }}
                </p>
                <p class="text-xs text-emerald-600 mt-1 font-medium">● Motor PostgreSQL activo</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Zona Horaria y Seguridad</p>
                <p class="text-lg font-bold text-slate-900 mt-1">{{ config('app.timezone') }}</p>
                <p class="text-xs text-emerald-600 mt-1 font-medium">● Cifrado AES-256 activo</p>
            </div>
        </section>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-2">
                <h2 class="font-bold text-slate-900">Estudiantes (Carrera y CBT)</h2>
                <p class="text-sm text-slate-600">
                    Regístrate con tu DNI de 8 dígitos para agendar citas (presenciales o virtuales), gestionar tus reservas
                    o reportar casos de compañeros que requieran apoyo.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-2">
                <h2 class="font-bold text-slate-900">Docentes</h2>
                <p class="text-sm text-slate-600">
                    Accede con tu cuenta para solicitar atención personal o derivar tempranamente casos de estudiantes desde
                    aula al área de Psicología.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-2">
                <h2 class="font-bold text-slate-900">Horario de Atención</h2>
                <p class="text-sm text-slate-600">
                    Lunes a Viernes de <strong>08:00 a.m. a 2:30 p.m.</strong> en bloques fijos de <strong>40
                        minutos</strong> (hasta 6 atenciones diarias, operativo todo el año).
                </p>
            </div>
        </section>

    </div>
@endsection
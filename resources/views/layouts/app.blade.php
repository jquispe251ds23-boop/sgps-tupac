<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col antialiased">

    <header x-data="{ menuAbierto: false }" class="bg-red-800 text-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('inicio') }}" class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-lg bg-white text-red-800 font-extrabold flex items-center justify-center text-sm shadow">
                        PSI
                    </div>
                    <div class="leading-tight">
                        <span class="font-bold text-sm sm:text-base block">{{ config('app.name') }}</span>
                        <span class="text-[11px] text-red-200 hidden sm:block">Área de Psicología y Tutoría</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-1 text-xs xl:text-sm font-medium">
                    @guest
                        <a href="{{ route('inicio') }}"
                            class="px-3 py-2 rounded-lg {{ request()->routeIs('inicio') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                            Inicio
                        </a>
                        <a href="{{ route('casos.create') }}"
                            class="px-3 py-2 rounded-lg {{ request()->routeIs('casos.*') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                            Reportar Caso
                        </a>
                        <a href="{{ route('registro') }}"
                            class="px-3 py-2 rounded-lg {{ request()->routeIs('registro') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                            Registrarse
                        </a>
                        <a href="{{ route('login') }}"
                            class="ml-2 px-3.5 py-2 rounded-lg bg-white text-red-800 font-semibold hover:bg-red-50 transition">
                            Iniciar Sesión
                        </a>
                    @endguest

                    @auth
                        @if(auth()->user()->esPsicologo())
                            <a href="{{ route('psicologo.panel') }}"
                                class="px-2.5 py-2 rounded-lg {{ request()->routeIs('psicologo.panel') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Panel
                            </a>
                            <a href="{{ route('psicologo.agenda.index') }}"
                                class="px-2.5 py-2 rounded-lg {{ request()->routeIs('psicologo.agenda.*') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Agenda
                            </a>
                            <a href="{{ route('psicologo.pacientes.index') }}"
                                class="px-2.5 py-2 rounded-lg {{ request()->routeIs('psicologo.pacientes.*') || request()->routeIs('psicologo.fichas.*') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Pacientes
                            </a>
                            <a href="{{ route('psicologo.padron.index') }}"
                                class="px-2.5 py-2 rounded-lg {{ request()->routeIs('psicologo.padron.*') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Padrón
                            </a>
                            <a href="{{ route('psicologo.disponibilidad.index') }}"
                                class="px-2.5 py-2 rounded-lg {{ request()->routeIs('psicologo.disponibilidad.*') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Horarios
                            </a>
                            <a href="{{ route('psicologo.grupales.index') }}"
                                class="px-2.5 py-2 rounded-lg {{ request()->routeIs('psicologo.grupales.*') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Grupales
                            </a>
                            <a href="{{ route('psicologo.casos.index') }}"
                                class="px-2.5 py-2 rounded-lg {{ request()->routeIs('psicologo.casos.*') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Casos
                            </a>
                            <a href="{{ route('psicologo.usuarios.index') }}"
                                class="px-2.5 py-2 rounded-lg {{ request()->routeIs('psicologo.usuarios.*') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Usuarios
                            </a>
                            <a href="{{ route('psicologo.reportes.index') }}"
                                class="px-2.5 py-2 rounded-lg {{ request()->routeIs('psicologo.reportes.*') || request()->routeIs('psicologo.auditoria') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Reportes
                            </a>
                        @else
                            <a href="{{ route('panel.usuario') }}"
                                class="px-3 py-2 rounded-lg {{ request()->routeIs('panel.usuario') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Mi Panel
                            </a>
                            <a href="{{ route('citas.reservar') }}"
                                class="px-3 py-2 rounded-lg {{ request()->routeIs('citas.reservar') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Agendar Cita
                            </a>
                            <a href="{{ route('citas.mias') }}"
                                class="px-3 py-2 rounded-lg {{ request()->routeIs('citas.mias') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Mis Citas
                            </a>
                            <a href="{{ route('casos.create') }}"
                                class="px-3 py-2 rounded-lg {{ request()->routeIs('casos.*') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                                Reportar Caso
                            </a>
                        @endif

                        <div class="ml-2 pl-2 border-l border-red-700 flex items-center gap-2">
                            <span class="text-xs text-red-100 max-w-[130px] truncate">{{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="px-2.5 py-1.5 rounded-lg bg-red-950/70 hover:bg-red-950 text-white text-xs font-semibold transition">
                                    Salir
                                </button>
                            </form>
                        </div>
                    @endauth
                </nav>

                <button @click="menuAbierto = !menuAbierto" type="button"
                    class="lg:hidden p-2 rounded-lg text-red-100 hover:bg-red-700 focus:outline-none"
                    aria-label="Abrir menú">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!menuAbierto" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="menuAbierto" x-cloak stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <nav x-show="menuAbierto" x-cloak x-transition
            class="lg:hidden bg-red-900 border-t border-red-700 px-4 py-3 space-y-1 text-sm">
            @guest
                <a href="{{ route('inicio') }}" class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Inicio</a>
                <a href="{{ route('casos.create') }}"
                    class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Reportar Caso</a>
                <a href="{{ route('registro') }}"
                    class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Registrarse</a>
                <a href="{{ route('login') }}"
                    class="block px-3 py-2 mt-2 rounded-lg bg-white text-red-800 text-center font-semibold">Iniciar
                    Sesión</a>
            @endguest

            @auth
                <div class="px-3 py-2 text-xs text-red-200 border-b border-red-800 mb-1">
                    Conectado como <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->rol }})
                </div>
                @if(auth()->user()->esPsicologo())
                    <a href="{{ route('psicologo.panel') }}"
                        class="block px-3 py-2 rounded-lg text-white hover:bg-red-800">Panel</a>
                    <a href="{{ route('psicologo.agenda.index') }}"
                        class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Agenda</a>
                    <a href="{{ route('psicologo.pacientes.index') }}"
                        class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Pacientes</a>
                    <a href="{{ route('psicologo.padron.index') }}"
                        class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Padrón CSV</a>
                    <a href="{{ route('psicologo.disponibilidad.index') }}"
                        class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Horarios</a>
                    <a href="{{ route('psicologo.grupales.index') }}"
                        class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Grupales</a>
                    <a href="{{ route('psicologo.casos.index') }}"
                        class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Casos Reportados</a>
                    <a href="{{ route('psicologo.usuarios.index') }}"
                        class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Usuarios</a>
                    <a href="{{ route('psicologo.reportes.index') }}"
                        class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Reportes PDF/CSV</a>
                    <a href="{{ route('psicologo.auditoria') }}"
                        class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Auditoría</a>
                @else
                    <a href="{{ route('panel.usuario') }}" class="block px-3 py-2 rounded-lg text-white hover:bg-red-800">Mi
                        Panel</a>
                    <a href="{{ route('citas.reservar') }}"
                        class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Agendar Cita</a>
                    <a href="{{ route('citas.mias') }}" class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Mis
                        Citas</a>
                    <a href="{{ route('casos.create') }}"
                        class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Reportar Caso</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit"
                        class="w-full px-3 py-2 rounded-lg bg-red-950 text-white font-semibold text-center">
                        Cerrar Sesión
                    </button>
                </form>
            @endauth
        </nav>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('exito'))
            <div
                class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('exito') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="bg-white border-t border-slate-200 py-4 mt-auto">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <p>I.E.S.T.P. "Túpac Amaru" – Cusco · Sistema de Gestión Psicológica (SGPS)</p>
            <p>Confidencialidad protegida bajo la Ley N° 29733</p>
        </div>
    </footer>

</body>

</html>
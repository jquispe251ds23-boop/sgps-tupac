<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>

    <!-- Tailwind CSS y Alpine.js por CDN (sin compilación Vite requerida) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col antialiased">

    <!-- Barra de Navegación Responsive -->
    <header x-data="{ menuAbierto: false }" class="bg-red-800 text-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo / Nombre -->
                <a href="{{ route('inicio') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-white text-red-800 font-extrabold flex items-center justify-center text-sm shadow">
                        PSI
                    </div>
                    <div class="leading-tight">
                        <span class="font-bold text-sm sm:text-base block">{{ config('app.name') }}</span>
                        <span class="text-[11px] text-red-200 hidden sm:block">Área de Psicología y Tutoría</span>
                    </div>
                </a>

                <!-- Menú Escritorio -->
                <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('inicio') }}"
                       class="px-3 py-2 rounded-lg {{ request()->routeIs('inicio') ? 'bg-red-900 text-white' : 'text-red-100 hover:bg-red-700' }} transition">
                        Inicio
                    </a>
                    <a href="#" class="px-3 py-2 rounded-lg text-red-100 hover:bg-red-700 transition">
                        Agendar Cita
                    </a>
                    <a href="#" class="px-3 py-2 rounded-lg text-red-100 hover:bg-red-700 transition">
                        Mis Citas
                    </a>
                    <a href="#" class="px-3 py-2 rounded-lg text-red-100 hover:bg-red-700 transition">
                        Reportar Caso
                    </a>
                    <a href="#" class="ml-2 px-3.5 py-2 rounded-lg bg-white text-red-800 font-semibold hover:bg-red-50 transition">
                        Iniciar Sesión
                    </a>
                </nav>

                <!-- Botón Hamburguesa Móvil -->
                <button @click="menuAbierto = !menuAbierto" type="button"
                        class="md:hidden p-2 rounded-lg text-red-100 hover:bg-red-700 focus:outline-none"
                        aria-label="Abrir menú">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!menuAbierto" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="menuAbierto" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menú Desplegable Móvil -->
        <nav x-show="menuAbierto" x-cloak x-transition class="md:hidden bg-red-900 border-t border-red-700 px-4 py-3 space-y-1 text-sm">
            <a href="{{ route('inicio') }}" class="block px-3 py-2 rounded-lg text-white bg-red-950/50 font-medium">Inicio</a>
            <a href="#" class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Agendar Cita</a>
            <a href="#" class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Mis Citas</a>
            <a href="#" class="block px-3 py-2 rounded-lg text-red-100 hover:bg-red-800">Reportar Caso</a>
            <a href="#" class="block px-3 py-2 mt-2 rounded-lg bg-white text-red-800 text-center font-semibold">Iniciar Sesión</a>
        </nav>
    </header>

    <!-- Contenido Principal -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('contenido')
    </main>

    <!-- Pie de Página -->
    <footer class="bg-white border-t border-slate-200 py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <p>I.E.S.T.P. "Túpac Amaru" – Cusco · Sistema de Gestión Psicológica (SGPS)</p>
            <p>Confidencialidad protegida bajo la Ley N° 29733</p>
        </div>
    </footer>

</body>
</html>
@extends('layouts.app')

@section('titulo', 'Iniciar Sesión')

@section('contenido')
    <div class="max-w-md mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-xl bg-red-800 text-white font-bold flex items-center justify-center mx-auto mb-3">
                PSI
            </div>
            <h1 class="text-xl font-bold text-slate-900">Iniciar Sesión</h1>
            <p class="text-sm text-slate-500">Accede a tu cuenta de Estudiante, Docente o Psicología</p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg p-3 space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Correo
                    electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="correo@ejemplo.com"
                    class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 focus:border-red-700 outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Contraseña</label>
                <input id="password" type="password" name="password" required placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-red-700 focus:border-red-700 outline-none">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-red-700 focus:ring-red-700">
                Mantener sesión iniciada
            </label>

            <button type="submit"
                class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2.5 rounded-xl text-sm transition shadow-sm">
                Ingresar al Sistema
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-center text-xs text-slate-600">
            ¿Eres estudiante o docente y aún no tienes cuenta?
            <a href="{{ route('registro') }}" class="text-red-700 font-semibold hover:underline">Regístrate con tu DNI
                aquí</a>
        </div>
    </div>
@endsection
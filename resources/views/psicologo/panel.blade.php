@extends('layouts.app')

@section('titulo', 'Panel del Psicólogo')

@section('contenido')
    <div class="space-y-6">
        <div
            class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span
                    class="text-xs font-bold uppercase text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full">
                    Administrador Total · Acceso Clínico AES-256
                </span>
                <h1 class="text-2xl font-bold text-slate-900 mt-2">Panel del Área de Psicología</h1>
                <p class="text-sm text-slate-500">Bienvenido(a), {{ auth()->user()->name }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Padrón Cargado</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalPadron }}</p>
                <p class="text-xs text-slate-500 mt-1">Registros institucionales</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Pacientes Registrados</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalPacientes }}</p>
                <p class="text-xs text-slate-500 mt-1">Estudiantes, docentes y familiares</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Citas de Hoy</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $citasHoy }}</p>
                <p class="text-xs text-slate-500 mt-1">Tope operativo: 6 por día</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Casos Reportados</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $casosPendientes }}</p>
                <p class="text-xs text-slate-500 mt-1">Pendientes de revisión</p>
            </div>
        </div>
    </div>
@endsection
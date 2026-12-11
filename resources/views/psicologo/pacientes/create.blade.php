@extends('layouts.app')

@section('titulo', 'Registro Rápido de Paciente')

@section('contenido')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <div class="mb-6">
            <h1 class="text-xl font-bold text-slate-900">Registro Rápido de Paciente</h1>
            <p class="text-sm text-slate-500">Para estudiantes nuevos, docentes o familiares atendidos directamente en
                consultorio.</p>
        </div>

        <form method="POST" action="{{ route('psicologo.pacientes.store') }}">
            @csrf
            @include('psicologo.pacientes._form')
        </form>
    </div>
@endsection
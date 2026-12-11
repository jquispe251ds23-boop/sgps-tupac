@extends('layouts.app')

@section('titulo', 'Editar Paciente')

@section('contenido')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <div class="mb-6">
            <h1 class="text-xl font-bold text-slate-900">Editar Datos del Paciente</h1>
            <p class="text-sm text-slate-500">{{ $paciente->nombre_completo }} (DNI: {{ $paciente->dni }})</p>
        </div>

        <form method="POST" action="{{ route('psicologo.pacientes.update', $paciente) }}">
            @csrf
            @method('PUT')
            @include('psicologo.pacientes._form', ['paciente' => $paciente])
        </form>
    </div>
@endsection
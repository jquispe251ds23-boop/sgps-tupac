<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarPacienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esPsicologo() ?? false;
    }

    public function rules(): array
    {
        return [
            'dni' => [
                'required',
                'digits:8',
                Rule::unique('pacientes', 'dni'),
                Rule::unique('psicologos', 'dni'),
            ],
            'tipo_paciente' => ['required', 'in:estudiante_carrera,estudiante_cbt,docente,familiar'],
            'nombres' => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'carrera' => ['nullable', 'required_if:tipo_paciente,estudiante_carrera', 'string', 'max:120'],
            'ciclo' => ['nullable', 'required_if:tipo_paciente,estudiante_carrera', 'string', 'max:20'],
            'celular' => ['nullable', 'digits_between:9,15'],
            'correo' => ['nullable', 'email', 'max:120'],
            'parentesco_referencia' => ['nullable', 'required_if:tipo_paciente,familiar', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos numéricos (RN01).',
            'dni.unique' => 'Este DNI ya está registrado como paciente o personal.',
            'carrera.required_if' => 'Indica la carrera profesional del estudiante.',
            'ciclo.required_if' => 'Indica el ciclo académico del estudiante.',
            'parentesco_referencia.required_if' => 'Indica el parentesco o estudiante de referencia para el familiar.',
        ];
    }
}
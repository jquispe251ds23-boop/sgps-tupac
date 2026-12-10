<?php

namespace Database\Seeders;

use App\Models\AuditoriaEvento;
use App\Models\Disponibilidad;
use App\Models\FichaClinica;
use App\Models\Paciente;
use App\Models\PadronInstitucional;
use App\Models\Psicologo;
use App\Models\SesionClinica;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SgpsInicialSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuario Administrador / Psicólogo
        $userPsicologo = User::firstOrCreate(
            ['email' => 'psicologia@istta.edu.pe'],
            [
                'name' => 'Lic. María Elena González Quispe',
                'password' => Hash::make('password123'),
                'rol' => 'psicologo',
                'activo' => true,
            ]
        );

        $psicologo = Psicologo::firstOrCreate(
            ['user_id' => $userPsicologo->id],
            [
                'dni' => '41234567',
                'nombres' => 'María Elena',
                'apellidos' => 'González Quispe',
                'numero_colegiatura' => 'C.Ps.P. 24891',
                'especialidad' => 'Psicología Educativa y Tutoría',
                'celular' => '984112233',
                'activo' => true,
            ]
        );

        // 2. Bloques horarios fijos de 40 min (08:00 a 14:00, máx 6 activos por día - RN1)
        $bloques = [
            ['08:00:00', '08:40:00', true],
            ['08:40:00', '09:20:00', true],
            ['09:20:00', '10:00:00', true],
            ['10:00:00', '10:40:00', true],
            ['10:40:00', '11:20:00', true],
            ['11:20:00', '12:00:00', true],
            ['12:00:00', '12:40:00', false],
            ['12:40:00', '13:20:00', false],
            ['13:20:00', '14:00:00', false],
        ];

        for ($dia = 1; $dia <= 5; $dia++) {
            foreach ($bloques as [$inicio, $fin, $activo]) {
                Disponibilidad::firstOrCreate(
                    [
                        'psicologo_id' => $psicologo->id,
                        'dia_semana' => $dia,
                        'hora_inicio' => $inicio,
                    ],
                    [
                        'hora_fin' => $fin,
                        'activo' => $activo,
                    ]
                );
            }
        }

        // 3. Padrón Institucional de prueba (para autocompletar por DNI)
        $padron = [
            [
                'dni' => '72459102',
                'nombres' => 'Lucía Fernanda',
                'apellidos' => 'García Moreno',
                'tipo_perfil' => 'estudiante_carrera',
                'carrera' => 'Desarrollo de Sistemas de Información',
                'ciclo' => 'IV Ciclo',
                'celular' => '984556677',
                'correo_institucional' => '72459102@istta.edu.pe',
            ],
            [
                'dni' => '74889900',
                'nombres' => 'Diego Alonso',
                'apellidos' => 'Huamán Quispe',
                'tipo_perfil' => 'estudiante_carrera',
                'carrera' => 'Contabilidad',
                'ciclo' => 'II Ciclo',
                'celular' => '984334455',
                'correo_institucional' => '74889900@istta.edu.pe',
            ],
            [
                'dni' => '76112233',
                'nombres' => 'Valeria Sofía',
                'apellidos' => 'Ccahuana Mamani',
                'tipo_perfil' => 'estudiante_cbt',
                'carrera' => 'CBT - Ciclo Básico Tecnológico',
                'ciclo' => 'CBT',
                'celular' => '984778899',
                'correo_institucional' => '76112233@istta.edu.pe',
            ],
            [
                'dni' => '23948120',
                'nombres' => 'Carlos Alberto',
                'apellidos' => 'Mendoza Rojas',
                'tipo_perfil' => 'docente',
                'carrera' => 'Mecatrónica Automotriz',
                'ciclo' => 'Docente',
                'celular' => '984998877',
                'correo_institucional' => '23948120@istta.edu.pe',
            ],
        ];

        foreach ($padron as $registro) {
            PadronInstitucional::firstOrCreate(['dni' => $registro['dni']], $registro);
        }

        // 4. Usuario Estudiante de prueba + Paciente
        $userEstudiante = User::firstOrCreate(
            ['email' => '72459102@istta.edu.pe'],
            [
                'name' => 'Lucía Fernanda García Moreno',
                'password' => Hash::make('password123'),
                'rol' => 'estudiante',
                'activo' => true,
            ]
        );

        $pacienteEstudiante = Paciente::firstOrCreate(
            ['dni' => '72459102'],
            [
                'user_id' => $userEstudiante->id,
                'nombres' => 'Lucía Fernanda',
                'apellidos' => 'García Moreno',
                'tipo_paciente' => 'estudiante_carrera',
                'carrera' => 'Desarrollo de Sistemas de Información',
                'ciclo' => 'IV Ciclo',
                'celular' => '984556677',
                'correo' => '72459102@istta.edu.pe',
            ]
        );

        // 5. Usuario Docente de prueba + Paciente
        $userDocente = User::firstOrCreate(
            ['email' => '23948120@istta.edu.pe'],
            [
                'name' => 'Carlos Alberto Mendoza Rojas',
                'password' => Hash::make('password123'),
                'rol' => 'docente',
                'activo' => true,
            ]
        );

        Paciente::firstOrCreate(
            ['dni' => '23948120'],
            [
                'user_id' => $userDocente->id,
                'nombres' => 'Carlos Alberto',
                'apellidos' => 'Mendoza Rojas',
                'tipo_paciente' => 'docente',
                'carrera' => 'Mecatrónica Automotriz',
                'ciclo' => 'Docente',
                'celular' => '984998877',
                'correo' => '23948120@istta.edu.pe',
            ]
        );

        // 6. Ficha Clínica + Sesión de prueba (cifradas con AES-256 automáticamente)
        $ficha = FichaClinica::firstOrCreate(
            ['paciente_id' => $pacienteEstudiante->id],
            [
                'codigo_expediente' => 'EXP-2026-0001',
                'fecha_apertura' => now()->toDateString(),
                'antecedentes' => 'Sin antecedentes clínicos previos registrados.',
                'motivo_consulta_inicial' => 'Estrés académico por inicio de prácticas preprofesionales.',
                'estado' => 'activo',
            ]
        );

        SesionClinica::firstOrCreate(
            [
                'ficha_clinica_id' => $ficha->id,
                'numero_sesion' => 1,
            ],
            [
                'cita_id' => null,
                'psicologo_id' => $psicologo->id,
                'fecha_sesion' => now()->toDateString(),
                'modalidad' => 'presencial',
                'diagnostico' => 'Ansiedad situacional leve ante carga académica.',
                'observaciones_privadas' => 'La estudiante muestra buena disposición para aplicar técnicas de organización.',
                'compromisos' => 'Elaborar horario semanal de estudio y descanso.',
                'tareas_proxima_cita' => 'Traer registro de horas de sueño de la semana.',
            ]
        );

        AuditoriaEvento::create([
            'user_id' => $userPsicologo->id,
            'accion' => 'SEED_INICIAL_EJECUTADO',
            'entidad' => 'Sistema',
            'entidad_id' => null,
            'detalle' => 'Carga inicial de psicólogo, disponibilidad base, padrón y expediente de prueba.',
            'ip_address' => '127.0.0.1',
        ]);
    }
}
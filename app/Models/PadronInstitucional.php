<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PadronInstitucional extends Model
{
    protected $table = 'padron_institucional';

    protected $fillable = [
        'dni',
        'nombres',
        'apellidos',
        'tipo_perfil',
        'carrera',
        'ciclo',
        'celular',
        'correo_institucional',
    ];

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombres} {$this->apellidos}");
    }
}
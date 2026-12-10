<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActividadGrupal extends Model
{
    protected $table = 'actividades_grupales';

    protected $fillable = [
        'psicologo_id',
        'tipo_actividad',
        'titulo',
        'carrera',
        'ciclo',
        'fecha',
        'modalidad',
        'enlace_virtual',
        'cantidad_asistentes',
        'descripcion',
        'resultado_observado',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'cantidad_asistentes' => 'integer',
        ];
    }

    public function psicologo(): BelongsTo
    {
        return $this->belongsTo(Psicologo::class, 'psicologo_id');
    }
}
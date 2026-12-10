<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SesionClinica extends Model
{
    protected $table = 'sesiones_clinicas';

    protected $fillable = [
        'ficha_clinica_id',
        'cita_id',
        'psicologo_id',
        'numero_sesion',
        'fecha_sesion',
        'modalidad',
        'enlace_virtual',
        'diagnostico',
        'observaciones_privadas',
        'compromisos',
        'tareas_proxima_cita',
    ];

    protected function casts(): array
    {
        return [
            'fecha_sesion' => 'date',
            'numero_sesion' => 'integer',
            'diagnostico' => 'encrypted',
            'observaciones_privadas' => 'encrypted',
            'compromisos' => 'encrypted',
            'tareas_proxima_cita' => 'encrypted',
        ];
    }

    public function fichaClinica(): BelongsTo
    {
        return $this->belongsTo(FichaClinica::class, 'ficha_clinica_id');
    }

    public function cita(): BelongsTo
    {
        return $this->belongsTo(Cita::class, 'cita_id');
    }

    public function psicologo(): BelongsTo
    {
        return $this->belongsTo(Psicologo::class, 'psicologo_id');
    }
}
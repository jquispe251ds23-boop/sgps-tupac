<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cita extends Model
{
    protected $table = 'citas';

    protected $fillable = [
        'paciente_id',
        'psicologo_id',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'modalidad',
        'enlace_virtual',
        'motivo_consulta',
        'estado',
        'motivo_cancelacion',
        'registrado_por_user_id',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function psicologo(): BelongsTo
    {
        return $this->belongsTo(Psicologo::class, 'psicologo_id');
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por_user_id');
    }

    public function sesionClinica(): HasOne
    {
        return $this->hasOne(SesionClinica::class, 'cita_id');
    }
}
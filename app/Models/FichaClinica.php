<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FichaClinica extends Model
{
    protected $table = 'fichas_clinicas';

    protected $fillable = [
        'paciente_id',
        'codigo_expediente',
        'fecha_apertura',
        'antecedentes',
        'motivo_consulta_inicial',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'date',
            'antecedentes' => 'encrypted',
            'motivo_consulta_inicial' => 'encrypted',
        ];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function sesiones(): HasMany
    {
        return $this->hasMany(SesionClinica::class, 'ficha_clinica_id')->orderByDesc('numero_sesion');
    }
}
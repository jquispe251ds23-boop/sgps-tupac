<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExcepcionAgenda extends Model
{
    protected $table = 'excepciones_agenda';

    protected $fillable = [
        'psicologo_id',
        'fecha',
        'hora_inicio',
        'motivo',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    public function psicologo(): BelongsTo
    {
        return $this->belongsTo(Psicologo::class, 'psicologo_id');
    }
}
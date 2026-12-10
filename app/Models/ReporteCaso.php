<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReporteCaso extends Model
{
    protected $table = 'reportes_casos';

    protected $fillable = [
        'reportado_por_user_id',
        'nombre_reportante',
        'contacto_reportante',
        'tipo_reportante',
        'dni_afectado',
        'nombre_afectado',
        'carrera_afectado',
        'celular_afectado',
        'descripcion_caso',
        'estado',
        'notas_psicologo',
    ];

    protected function casts(): array
    {
        return [
            'notas_psicologo' => 'encrypted',
        ];
    }

    public function reportadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reportado_por_user_id');
    }
}
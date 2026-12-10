<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Psicologo extends Model
{
    protected $table = 'psicologos';

    protected $fillable = [
        'user_id',
        'dni',
        'nombres',
        'apellidos',
        'numero_colegiatura',
        'especialidad',
        'celular',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function disponibilidades(): HasMany
    {
        return $this->hasMany(Disponibilidad::class, 'psicologo_id');
    }

    public function excepciones(): HasMany
    {
        return $this->hasMany(ExcepcionAgenda::class, 'psicologo_id');
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'psicologo_id');
    }

    public function sesionesClinicas(): HasMany
    {
        return $this->hasMany(SesionClinica::class, 'psicologo_id');
    }

    public function actividadesGrupales(): HasMany
    {
        return $this->hasMany(ActividadGrupal::class, 'psicologo_id');
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombres} {$this->apellidos}");
    }
}
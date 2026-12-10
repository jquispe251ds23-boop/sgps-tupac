<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'activo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function psicologo(): HasOne
    {
        return $this->hasOne(Psicologo::class, 'user_id');
    }

    public function paciente(): HasOne
    {
        return $this->hasOne(Paciente::class, 'user_id');
    }

    public function notificaciones(): HasMany
    {
        return $this->hasMany(NotificacionSistema::class, 'user_id');
    }

    public function reportesCasos(): HasMany
    {
        return $this->hasMany(ReporteCaso::class, 'reportado_por_user_id');
    }

    public function auditorias(): HasMany
    {
        return $this->hasMany(AuditoriaEvento::class, 'user_id');
    }

    public function esPsicologo(): bool
    {
        return $this->rol === 'psicologo';
    }

    public function esDocente(): bool
    {
        return $this->rol === 'docente';
    }

    public function esEstudiante(): bool
    {
        return $this->rol === 'estudiante';
    }
}
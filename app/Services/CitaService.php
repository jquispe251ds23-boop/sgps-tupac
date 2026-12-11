<?php

namespace App\Services;

use App\Http\Controllers\DisponibilidadController;
use App\Models\AuditoriaEvento;
use App\Models\Cita;
use App\Models\Disponibilidad;
use App\Models\ExcepcionAgenda;
use App\Models\NotificacionSistema;
use App\Models\Paciente;
use App\Models\Psicologo;
use Carbon\Carbon;
use DomainException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class CitaService
{
    public function obtenerBloquesParaFecha(int $psicologoId, string $fechaStr): array
    {
        $psicologo = Psicologo::find($psicologoId);

        if (!$psicologo || !$psicologo->activo) {
            return [
                'disponible_dia' => false,
                'mensaje' => 'El profesional seleccionado no se encuentra activo.',
                'bloques' => [],
            ];
        }

        $fecha = Carbon::parse($fechaStr)->startOfDay();
        $hoy = today();

        if ($fecha->lt($hoy)) {
            return [
                'disponible_dia' => false,
                'mensaje' => 'No se pueden programar citas en fechas pasadas (RN03).',
                'bloques' => [],
            ];
        }

        $diaSemana = $fecha->dayOfWeekIso; // 1=Lunes ... 7=Domingo
        if ($diaSemana > 5) {
            return [
                'disponible_dia' => false,
                'mensaje' => 'El Área de Psicología atiende únicamente de Lunes a Viernes (08:00 a.m. - 2:30 p.m.).',
                'bloques' => [],
            ];
        }

        // Verificar bloqueo de día completo
        $bloqueoDia = ExcepcionAgenda::where('psicologo_id', $psicologo->id)
            ->whereDate('fecha', $fecha)
            ->whereNull('hora_inicio')
            ->first();

        if ($bloqueoDia) {
            return [
                'disponible_dia' => false,
                'mensaje' => "Fecha no disponible: {$bloqueoDia->motivo}.",
                'bloques' => [],
            ];
        }

        // Verificar citas activas del día (tope máximo 6 - RN1)
        $citasActivas = Cita::where('psicologo_id', $psicologo->id)
            ->whereDate('fecha', $fecha)
            ->whereNotIn('estado', ['cancelada', 'reprogramada'])
            ->get();

        if ($citasActivas->count() >= 6) {
            return [
                'disponible_dia' => false,
                'mensaje' => 'El profesional alcanzó el límite máximo diario de 6 atenciones para esta fecha (RN1).',
                'bloques' => [],
            ];
        }

        $horasOcupadas = $citasActivas
            ->pluck('hora_inicio')
            ->map(fn($h) => substr((string) $h, 0, 8))
            ->all();

        $horasExcepcion = ExcepcionAgenda::where('psicologo_id', $psicologo->id)
            ->whereDate('fecha', $fecha)
            ->whereNotNull('hora_inicio')
            ->pluck('hora_inicio')
            ->map(fn($h) => substr((string) $h, 0, 8))
            ->all();

        $disponibilidades = Disponibilidad::where('psicologo_id', $psicologo->id)
            ->where('dia_semana', $diaSemana)
            ->where('activo', true)
            ->orderBy('hora_inicio')
            ->get();

        $esHoy = $fecha->isSameDay($hoy);
        $horaActual = now()->format('H:i:s');

        $bloques = [];
        foreach ($disponibilidades as $disp) {
            $inicio = substr((string) $disp->hora_inicio, 0, 8);
            $fin = substr((string) $disp->hora_fin, 0, 8);

            $ocupado = in_array($inicio, $horasOcupadas, true);
            $bloqueado = in_array($inicio, $horasExcepcion, true);
            $pasado = $esHoy && ($inicio <= $horaActual);

            $motivoNoDisponible = null;
            if ($ocupado) {
                $motivoNoDisponible = 'Ocupado';
            } elseif ($bloqueado) {
                $motivoNoDisponible = 'Bloqueado';
            } elseif ($pasado) {
                $motivoNoDisponible = 'Hora pasada';
            }

            $bloques[] = [
                'hora_inicio' => $inicio,
                'hora_fin' => $fin,
                'etiqueta' => substr($inicio, 0, 5) . ' - ' . substr($fin, 0, 5),
                'disponible' => !$ocupado && !$bloqueado && !$pasado,
                'estado_texto' => $motivoNoDisponible ?? 'Disponible',
            ];
        }

        $hayDisponibles = collect($bloques)->contains('disponible', true);

        return [
            'disponible_dia' => $hayDisponibles,
            'mensaje' => $hayDisponibles ? 'Selecciona un bloque de 40 minutos.' : 'No quedan bloques disponibles para esta fecha.',
            'bloques' => $bloques,
        ];
    }

    public function reservar(
        Paciente $paciente,
        int $psicologoId,
        string $fechaStr,
        string $horaInicio,
        string $modalidad,
        ?string $motivoConsulta,
        int $registradoPorUserId,
        string $ipAddress,
        ?string $enlaceVirtual = null
    ): Cita {
        $bloquesValidos = DisponibilidadController::BLOQUES_PERMITIDOS;
        if (!array_key_exists($horaInicio, $bloquesValidos)) {
            throw new DomainException('El bloque horario seleccionado no pertenece al rango permitido (08:00 AM - 02:30 PM).');
        }

        $horaFin = $bloquesValidos[$horaInicio];
        $fecha = Carbon::parse($fechaStr)->startOfDay();
        $hoy = today();

        if ($fecha->lt($hoy) || ($fecha->isSameDay($hoy) && $horaInicio <= now()->format('H:i:s'))) {
            throw new DomainException('No se puede programar una cita en una fecha u hora que ya pasó (RN03).');
        }

        $diaSemana = $fecha->dayOfWeekIso;
        if ($diaSemana > 5) {
            throw new DomainException('Las citas solo pueden programarse de Lunes a Viernes.');
        }

        try {
            return DB::transaction(function () use ($paciente, $psicologoId, $fecha, $diaSemana, $horaInicio, $horaFin, $modalidad, $enlaceVirtual, $motivoConsulta, $registradoPorUserId, $ipAddress) {
                // Concurrencia pesimista: bloqueamos la fila del psicólogo mientras validamos e insertamos
                $psicologo = Psicologo::where('id', $psicologoId)->lockForUpdate()->firstOrFail();

                if (!$psicologo->activo) {
                    throw new DomainException('El profesional no se encuentra activo para recibir citas (RN04).');
                }

                $habilitado = Disponibilidad::where('psicologo_id', $psicologo->id)
                    ->where('dia_semana', $diaSemana)
                    ->where('hora_inicio', $horaInicio)
                    ->where('activo', true)
                    ->exists();

                if (!$habilitado) {
                    throw new DomainException('El bloque seleccionado no está habilitado en el horario del psicólogo.');
                }

                $hayExcepcion = ExcepcionAgenda::where('psicologo_id', $psicologo->id)
                    ->whereDate('fecha', $fecha)
                    ->where(function ($q) use ($horaInicio) {
                        $q->whereNull('hora_inicio')->orWhere('hora_inicio', $horaInicio);
                    })
                    ->exists();

                if ($hayExcepcion) {
                    throw new DomainException('La fecha o bloque horario se encuentra bloqueado por excepción/feriado.');
                }

                $citasDelDia = Cita::where('psicologo_id', $psicologo->id)
                    ->whereDate('fecha', $fecha)
                    ->whereNotIn('estado', ['cancelada', 'reprogramada'])
                    ->lockForUpdate()
                    ->get();

                if ($citasDelDia->count() >= 6) {
                    throw new DomainException('El profesional ya alcanzó el tope máximo de 6 citas para ese día (RN1).');
                }

                $bloqueOcupado = $citasDelDia->contains(fn($c) => substr((string) $c->hora_inicio, 0, 8) === $horaInicio);
                if ($bloqueOcupado) {
                    throw new DomainException('El horario seleccionado ya fue reservado por otro usuario. Por favor elige otro bloque (RN3).');
                }

                $crucePaciente = Cita::where('paciente_id', $paciente->id)
                    ->whereDate('fecha', $fecha)
                    ->where('hora_inicio', $horaInicio)
                    ->whereNotIn('estado', ['cancelada', 'reprogramada'])
                    ->exists();

                if ($crucePaciente) {
                    throw new DomainException('Ya tienes una cita activa programada en ese mismo horario (RN02).');
                }

                $cita = Cita::create([
                    'paciente_id' => $paciente->id,
                    'psicologo_id' => $psicologo->id,
                    'fecha' => $fecha->toDateString(),
                    'hora_inicio' => $horaInicio,
                    'hora_fin' => $horaFin,
                    'modalidad' => $modalidad,
                    'enlace_virtual' => $modalidad === 'virtual' ? $enlaceVirtual : null,
                    'motivo_consulta' => $motivoConsulta ? trim($motivoConsulta) : null,
                    'estado' => 'reservada',
                    'registrado_por_user_id' => $registradoPorUserId,
                ]);

                NotificacionSistema::create([
                    'user_id' => $psicologo->user_id,
                    'titulo' => 'Nueva cita reservada',
                    'mensaje' => "{$paciente->nombre_completo} reservó cita para el {$fecha->format('d/m/Y')} a las " . substr($horaInicio, 0, 5) . " ({$modalidad}).",
                    'tipo' => 'cita',
                    'leida' => false,
                ]);

                AuditoriaEvento::create([
                    'user_id' => $registradoPorUserId,
                    'accion' => 'CITA_RESERVADA',
                    'entidad' => 'Cita',
                    'entidad_id' => $cita->id,
                    'detalle' => "Reserva para DNI {$paciente->dni} el {$fecha->format('Y-m-d')} " . substr($horaInicio, 0, 5) . " ({$modalidad}).",
                    'ip_address' => $ipAddress,
                ]);

                return $cita;
            });
        } catch (QueryException $e) {
            if ($e->getCode() === '23505') {
                throw new DomainException('El horario acaba de ser reservado por otro usuario. Por favor selecciona otro bloque.');
            }
            throw $e;
        }
    }

    public function cancelar(Cita $cita, string $motivo, int $userId, string $ipAddress): void
    {
        if (!in_array($cita->estado, ['reservada', 'confirmada'], true)) {
            throw new DomainException('Solo se pueden cancelar citas que estén reservadas o confirmadas (RN06).');
        }

        DB::transaction(function () use ($cita, $motivo, $userId, $ipAddress) {
            $cita->update([
                'estado' => 'cancelada',
                'motivo_cancelacion' => trim($motivo),
            ]);

            NotificacionSistema::create([
                'user_id' => $cita->psicologo->user_id,
                'titulo' => 'Cita cancelada (cupo liberado)',
                'mensaje' => "{$cita->paciente->nombre_completo} canceló su cita del {$cita->fecha->format('d/m/Y')} (" . substr($cita->hora_inicio, 0, 5) . "). Motivo: " . trim($motivo),
                'tipo' => 'cancelacion',
                'leida' => false,
            ]);

            AuditoriaEvento::create([
                'user_id' => $userId,
                'accion' => 'CITA_CANCELADA',
                'entidad' => 'Cita',
                'entidad_id' => $cita->id,
                'detalle' => "Cancelación de cita ({$cita->fecha->format('Y-m-d')} " . substr($cita->hora_inicio, 0, 5) . "). Motivo: " . trim($motivo),
                'ip_address' => $ipAddress,
            ]);
        });
    }

    public function reprogramar(
        Cita $citaAnterior,
        string $nuevaFecha,
        string $nuevaHoraInicio,
        int $userId,
        string $ipAddress
    ): Cita {
        if (!in_array($citaAnterior->estado, ['reservada', 'confirmada'], true)) {
            throw new DomainException('Esta cita ya no puede reprogramarse (RN06).');
        }

        if ($citaAnterior->fecha->toDateString() === $nuevaFecha && substr((string) $citaAnterior->hora_inicio, 0, 8) === $nuevaHoraInicio) {
            throw new DomainException('Debes elegir una fecha u horario distinto al actual.');
        }

        return DB::transaction(function () use ($citaAnterior, $nuevaFecha, $nuevaHoraInicio, $userId, $ipAddress) {
            // 1. Liberar la cita anterior conservando el registro histórico (RN4)
            $citaAnterior->update([
                'estado' => 'reprogramada',
                'motivo_cancelacion' => "Reprogramada hacia {$nuevaFecha} " . substr($nuevaHoraInicio, 0, 5),
            ]);

            // 2. Reservar el nuevo bloque con todas las validaciones de concurrencia
            $nuevaCita = $this->reservar(
                $citaAnterior->paciente,
                $citaAnterior->psicologo_id,
                $nuevaFecha,
                $nuevaHoraInicio,
                $citaAnterior->modalidad,
                $citaAnterior->motivo_consulta,
                $userId,
                $ipAddress,
                $citaAnterior->enlace_virtual
            );

            AuditoriaEvento::create([
                'user_id' => $userId,
                'accion' => 'CITA_REPROGRAMADA',
                'entidad' => 'Cita',
                'entidad_id' => $nuevaCita->id,
                'detalle' => "Reprogramada desde cita #{$citaAnterior->id} hacia {$nuevaFecha} " . substr($nuevaHoraInicio, 0, 5) . '.',
                'ip_address' => $ipAddress,
            ]);

            return $nuevaCita;
        });
    }
}
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->restrictOnDelete();
            $table->foreignId('psicologo_id')->constrained('psicologos')->restrictOnDelete();
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->string('modalidad', 20)->default('presencial'); // presencial, virtual
            $table->string('enlace_virtual', 255)->nullable();
            $table->string('motivo_consulta', 255)->nullable();
            $table->string('estado', 20)->default('reservada'); // reservada, confirmada, atendida, no_show, cancelada, reprogramada
            $table->string('motivo_cancelacion', 255)->nullable();
            $table->foreignId('registrado_por_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['psicologo_id', 'fecha']);
        });

        // Índice único parcial en PostgreSQL: impide doble reserva activa en el mismo bloque
        DB::statement("CREATE UNIQUE INDEX citas_bloque_activo_unique ON citas (psicologo_id, fecha, hora_inicio) WHERE estado NOT IN ('cancelada', 'reprogramada')");
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
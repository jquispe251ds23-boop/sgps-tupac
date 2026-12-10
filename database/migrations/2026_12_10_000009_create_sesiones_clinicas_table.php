<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sesiones_clinicas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ficha_clinica_id')->constrained('fichas_clinicas')->cascadeOnDelete();
            $table->foreignId('cita_id')->nullable()->unique()->constrained('citas')->nullOnDelete();
            $table->foreignId('psicologo_id')->constrained('psicologos')->restrictOnDelete();
            $table->unsignedInteger('numero_sesion')->default(1);
            $table->date('fecha_sesion');
            $table->string('modalidad', 20)->default('presencial'); // presencial, virtual
            $table->string('enlace_virtual', 255)->nullable();
            $table->text('diagnostico');                         // Cifrado AES-256 en el Modelo
            $table->text('observaciones_privadas');              // Cifrado AES-256 en el Modelo
            $table->text('compromisos')->nullable();             // Cifrado AES-256 en el Modelo
            $table->text('tareas_proxima_cita')->nullable();     // Cifrado AES-256 en el Modelo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesiones_clinicas');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('actividades_grupales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('psicologo_id')->constrained('psicologos')->restrictOnDelete();
            $table->string('tipo_actividad', 30); // charla, taller, orientacion
            $table->string('titulo', 150);
            $table->string('carrera', 120)->nullable();
            $table->string('ciclo', 20)->nullable();
            $table->date('fecha');
            $table->string('modalidad', 20)->default('presencial'); // presencial, virtual
            $table->string('enlace_virtual', 255)->nullable();
            $table->unsignedInteger('cantidad_asistentes')->default(0);
            $table->text('descripcion')->nullable();
            $table->text('resultado_observado')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades_grupales');
    }
};
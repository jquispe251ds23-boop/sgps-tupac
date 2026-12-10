<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('disponibilidades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('psicologo_id')->constrained('psicologos')->cascadeOnDelete();
            $table->unsignedTinyInteger('dia_semana'); // 1=Lunes, 2=Martes, 3=Miércoles, 4=Jueves, 5=Viernes
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['psicologo_id', 'dia_semana', 'hora_inicio'], 'disponibilidad_bloque_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disponibilidades');
    }
};
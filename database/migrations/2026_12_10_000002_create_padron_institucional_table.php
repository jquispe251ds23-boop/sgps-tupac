<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('padron_institucional', function (Blueprint $table) {
            $table->id();
            $table->string('dni', 8)->unique();
            $table->string('nombres', 80);
            $table->string('apellidos', 80);
            $table->string('tipo_perfil', 30); // estudiante_carrera, estudiante_cbt, docente
            $table->string('carrera', 120)->nullable();
            $table->string('ciclo', 20)->nullable();
            $table->string('celular', 15)->nullable();
            $table->string('correo_institucional', 120)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('padron_institucional');
    }
};
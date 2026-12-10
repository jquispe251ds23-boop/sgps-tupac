<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reportes_casos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reportado_por_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nombre_reportante', 120);
            $table->string('contacto_reportante', 50)->nullable();
            $table->string('tipo_reportante', 30); // estudiante, docente, familiar
            $table->string('dni_afectado', 8)->nullable();
            $table->string('nombre_afectado', 150);
            $table->string('carrera_afectado', 120)->nullable();
            $table->string('celular_afectado', 15)->nullable();
            $table->text('descripcion_caso');
            $table->string('estado', 20)->default('pendiente'); // pendiente, en_revision, atendido, descartado
            $table->text('notas_psicologo')->nullable();        // Cifrado AES-256 en el Modelo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes_casos');
    }
};
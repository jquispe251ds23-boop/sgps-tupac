<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fichas_clinicas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->unique()->constrained('pacientes')->cascadeOnDelete();
            $table->string('codigo_expediente', 30)->unique();
            $table->date('fecha_apertura');
            $table->text('antecedentes')->nullable();            // Cifrado AES-256 en el Modelo
            $table->text('motivo_consulta_inicial')->nullable(); // Cifrado AES-256 en el Modelo
            $table->string('estado', 20)->default('activo');     // activo, cerrado
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fichas_clinicas');
    }
};
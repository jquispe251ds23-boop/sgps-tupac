<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('excepciones_agenda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('psicologo_id')->constrained('psicologos')->cascadeOnDelete();
            $table->date('fecha');
            $table->time('hora_inicio')->nullable(); // Null = bloquea todo el día
            $table->string('motivo', 150);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('excepciones_agenda');
    }
};
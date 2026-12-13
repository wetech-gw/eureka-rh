<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feriados', function (Blueprint $table) {
            $table->id();
            $table->string('nome'); // Nome do feriado
            $table->date('data');   // Data do feriado
            $table->enum('tipo', ['Nacional', 'Internacional']); // Tipo de feriado
            $table->string('pais')->nullable(); // País (para internacionais)
            $table->text('descricao')->nullable(); // Descrição opcional
            $table->timestamps();

            // Índice para consultas rápidas por data e tipo
            $table->index('data');
            $table->index('tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feriados');
    }
};

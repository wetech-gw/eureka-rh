<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feriados', function (Blueprint $table) {
            // Renomeia a coluna única 'data' para 'data_inicio'
            $table->renameColumn('data', 'data_inicio');
            // Adiciona data_fim para feriados que duram vários dias
            $table->date('data_fim')->nullable()->after('data_inicio');
        });
    }

    public function down(): void
    {
        Schema::table('feriados', function (Blueprint $table) {
            $table->dropColumn('data_fim');
            $table->renameColumn('data_inicio', 'data');
        });
    }
};

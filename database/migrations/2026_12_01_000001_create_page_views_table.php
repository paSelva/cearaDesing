<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Visitas do site público para o painel da organização: só totais por dia, página e origem.
 * Sem IP, navegador, URL completa ou identificador de visitante (nada de dado pessoal, nada a expurgar).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_views', function (Blueprint $table): void {
            $table->id();
            $table->date('day');
            $table->string('route', 64);
            $table->string('source', 100);
            $table->unsignedInteger('views')->default(0);

            $table->unique(['day', 'route', 'source']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Pedido da organização (P9 revista): quem é estudante e também profissional concorre na 3.7
 * e nas outras categorias com o mesmo cadastro. Só acrescenta um valor ao enum.
 */
return new class extends Migration
{
    private const TYPES = ['profissional', 'escritorio_estudio_equipe_coletivo', 'estudante', 'empresa', 'instituicao', 'osc'];

    public function up(): void
    {
        Schema::table('participant_profiles', function (Blueprint $table): void {
            $table->enum('participant_type', [...self::TYPES, 'estudante_profissional'])->change();
        });
    }

    public function down(): void
    {
        if (DB::table('participant_profiles')->where('participant_type', 'estudante_profissional')->exists()) {
            throw new RuntimeException('Há participantes "Estudante e profissional"; o tipo não pode ser removido.');
        }

        Schema::table('participant_profiles', function (Blueprint $table): void {
            $table->enum('participant_type', self::TYPES)->change();
        });
    }
};

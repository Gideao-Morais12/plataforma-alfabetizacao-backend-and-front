<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('progresso', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->constrained('alunos');
            $table->integer('percentuacao')->default(0);
            $table->integer('pontuacao')->default(0);

            $table->string('nome_jogo');
            $table->integer('acertos')->default(0);
            $table->integer('erros')->default(0);
            $table->integer('tentativas')->default(0);
            $table->string('habilidade')->default('nenhuma habilidade aprendida ainda');
            $table->string('Dificuldade')->default('nenhuma');
            $table->timestamp('data_jogada')->useCurrent();
            $table->index(['aluno_id', 'data_jogada']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progresso');
        Schema::enableForeignKeyConstraints();
        Schema::disableForeignKeyConstraints();
    }
};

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
        Schema::create('atividade_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atividade_id')->constrained('atividades')->onDelete('cascade');
            $table->string('conteudo'); // Letra, sílaba ou palavra
            $table->string('palavra')->nullable(); // Ex: "Abacaxi"
            $table->string('imagem')->nullable(); // arquivo da imagem
            $table->string('audio')->nullable(); // arquivo de áudio
            $table->integer('ordem')->default(0); // ordem de exibição
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atividade_itens');
        Schema::enableForeignKeyConstraints();
        Schema::disableForeignKeyConstraints();
    }
};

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
        Schema::create('alunos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('img_aluno')->nullable();
            $table->date('data_nasc');
            $table->string('codigo_acesso')->unique();
            $table->boolean('ativo')->default(true);
            $table->foreignId('responsavel_id')->constrained('responsaveis'); // tabela plural
            $table->enum('genero', ['M','F']);
            $table->integer('limite_minutos')->default(30);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
    Schema::dropIfExists('alunos');
    Schema::enableForeignKeyConstraints();
    }
};

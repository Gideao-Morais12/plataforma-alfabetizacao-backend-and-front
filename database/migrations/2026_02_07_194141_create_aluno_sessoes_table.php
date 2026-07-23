<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aluno_sessoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->constrained('alunos')->onDelete('cascade');
            
            // --- CAMPOS ADICIONADOS/ALTERADOS ---
            
            // 1. Para identificar a sessão de hoje rapidamente
            $table->date('data'); 
            
            // 2. Para acumular o tempo gasto (essencial para o bloqueio)
            $table->integer('minutos_usados')->default(0);
            
            // 3. Para saber quando a sessão atual começou
            $table->timestamp('entrada_em')->nullable();
            
            // 4. Para registro de quando saiu (opcional)
            $table->timestamp('saida_em')->nullable();
            
            // 5. Opcional: para logs futuros
            $table->integer('tempo_total_segundos')->nullable(); 
            $table->boolean('ativa')->default(true);
            
            $table->timestamps();

            // Garante que só existe UM registro por aluno por dia
            $table->unique(['aluno_id', 'data']); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aluno_sessoes');
        Schema::enableForeignKeyConstraints();
        Schema::disableForeignKeyConstraints();
    }
};
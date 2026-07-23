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
        Schema::create('atividades', function (Blueprint $table) {
            $table->id();
            $table->string('nome'); // Ex: Vogais, Sílabas
            $table->text('descricao')->nullable();
            $table->enum('tipo', ['vogal','silaba','palavra','frase']);
            $table->integer('total_itens')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atividades');
        Schema::enableForeignKeyConstraints();
        Schema::disableForeignKeyConstraints();
    }
};

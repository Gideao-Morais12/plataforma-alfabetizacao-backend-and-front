<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progresso extends Model
{
    use HasFactory;

    protected $fillable = [
        'aluno_id',
        'nome_jogo',
        'pontuacao',
        'acertos',
        'erros',
        'tentativas',
        'habilidade',
        'data_jogada',
        'Dificuldade',
        'percentuacao'
    ];

    protected $table = 'progresso';

    public function aluno(){
        return $this->belongsTo(Aluno::class);
    }

  
}

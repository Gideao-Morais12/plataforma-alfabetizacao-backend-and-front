<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlunoSessao extends Model
{
    use HasFactory;
    protected $table = 'aluno_sessoes';
    protected $fillable = [
        'aluno_id',
        'entrada_em',
        'saida_em',
        'tempo_total_segundos',
        'ativa',
        'data',
        'minutos_usados'
    ];
    
  

    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }

  
}

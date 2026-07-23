<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtividadeItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'atividade_id',
        'conteudo',
        'palavra',
        'imagem',
        'audio',
        'ordem',
    ];

    protected $table = 'atividade_itens';


    public function atividade()
    {
        return $this->belongsTo(Atividade::class);
    }
}

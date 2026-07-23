<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Atividade extends Model
{
    use HasFactory;
    protected $fillable = [
        'nome',
        'descricao',
        'tipo',
        'total_itens',
    ];
    protected $table = 'atividades';


    public function itens()
    {
        return $this->hasMany(AtividadeItem::class);
    }

    public function progresso()
    {
        return $this->hasMany(Progresso::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Aluno;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Responsavel extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = 'responsaveis'; // <- CORRIGIR O NOME DA TABELA
    protected $fillable = [
        'nome', 'email', 'telefone1','password', 'img_resp'
    ];

    protected $guard = 'responsavel';

    public function aluno(){
        return $this->hasMany(Aluno::class);
    }

    
}

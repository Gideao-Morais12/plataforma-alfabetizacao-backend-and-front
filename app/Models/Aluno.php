<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon; // Importante
use Laravel\Sanctum\HasApiTokens;

class Aluno extends Model
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'nome', 'data_nasc', 'genero', 'img_aluno', 'codigo_acesso', 'responsavel_id', 'limite_minutos'
    ];

    // Relacionamento com Sessões
    public function sessoes()
    {
        return $this->hasMany(AlunoSessao::class);
    }

    // Relacionamento para pegar a sessão de HOJE facilmente
    public function sessaoDeHoje()
    {
        return $this->hasOne(AlunoSessao::class)->where('data', today());
    }
    public function progressos()
    {
        // Certifique-se de que o nome da tabela/model está correto
        // e que a chave estrangeira em 'progressos' seja 'aluno_id'
        return $this->hasMany(Progresso::class, 'aluno_id');
    }

    /**
     * Accessor: Calcula quantos minutos o aluno usou HOJE.
     * Soma o que está salvo no banco + o tempo da sessão atual aberta.
     */
    public function getTempoHojeAttribute()
    {
        $sessao = $this->sessaoDeHoje;
        
        if (!$sessao) {
            return 0;
        }

        // 1. Pega o tempo já salvo no banco (de sessões anteriores de hoje)
        $minutosAcumulados = $sessao->minutos_usados;

        // 2. Adiciona o tempo da sessão ATUAL (se ele entrou agora e está jogando)
        if ($sessao->entrada_em) {
            $entrada = Carbon::parse($sessao->entrada_em);
            $agora = Carbon::now();
            
            // Diferença em minutos
            $minutosSessaoAtual = $entrada->diffInMinutes($agora);
            
            $minutosAcumulados += $minutosSessaoAtual;
        }

        return $minutosAcumulados;
    }

    /**
     * Accessor: Verifica se atingiu o limite.
     */
    public function getLimiteAtingidoAttribute()
    {
        // Se o limite for 0 ou null, não bloqueia (acesso ilimitado)
        if ($this->limite_minutos <= 0) {
            return false;
        }

        return $this->tempo_hoje >= $this->limite_minutos;
    }
    
    /**
     * Accessor: Quanto tempo resta (opcional, para exibir no frontend).
     */
    public function getTempoRestanteAttribute()
    {
        $restante = $this->limite_minutos - $this->tempo_hoje;
        return max(0, $restante); // Nunca retorna negativo
    }
}
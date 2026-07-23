<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // Use ShouldBroadcastNow para enviar imediatamente
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProgressoAtualizado implements ShouldBroadcastNow // Mudança aqui
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $alunoId;
    public $responsavelId;
    public $dados;

    public function __construct($alunoId, $responsavelId, $dados)
    {
        $this->alunoId = $alunoId;
        $this->responsavelId = $responsavelId;
        $this->dados = $dados;
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('responsavel.' . $this->responsavelId)];
    }
    
    public function broadcastAs()
    {
        return 'progresso.atualizado';
    }
    
    public function broadcastWith()
    {
        return [
            'aluno_id' => $this->alunoId,
            'aluno_nome' => $this->dados['aluno_nome'],
            'progresso' => [
                'acertos' => $this->dados['acertos'],
                'erros' => $this->dados['erros'],
                'tentativas' => $this->dados['tentativas'],
                'pontuacao' => $this->dados['pontuacao'],
                'percentual' => $this->dados['percentual'],
                'atividade' => $this->dados['atividade']
            ],
            'timestamp' => now()->toIso8601String()
        ];
    }
}
<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AlunoDesbloqueado implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    
    public $alunoId;
    public $novoLimite;
    public $sessaoId;
    public $timestamp;

    /**
     * Create a new event instance.
     */
    public function __construct($alunoId, $novoLimite, $sessaoId)
    {
        $this->alunoId = $alunoId;
        $this->novoLimite = $novoLimite;
        $this->sessaoId = $sessaoId;
        $this->timestamp = now()->toIso8601String();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Canal privado do aluno
        return [new Channel('aluno.' . $this->alunoId)];
    }

    public function broadcastAs()
    {
        return 'desbloqueado';
    }

    public function broadcastWith()
    {
        return [
            'aluno_id' => $this->alunoId,
            'limite_minutos' => $this->novoLimite,
            'sessao_id' => $this->sessaoId,
            'timestamp' => $this->timestamp,
            'mensagem' => 'Seu tempo foi aumentado! 🎉'
        ];
    }

}

<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TempoAtualizado implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $alunoId;
    public $responsavelId;
    public $minutosUsados;
    public $limiteMinutos;
    public $percentual;
    public $timestamp;

    /**
     * Create a new event instance.
     */
    public function __construct($alunoId, $responsavelId, $minutosUsados, $limiteMinutos)
    {
        $this->alunoId = $alunoId;
        $this->responsavelId = $responsavelId;
        $this->minutosUsados = $minutosUsados;
        $this->limiteMinutos = $limiteMinutos;
        $this->percentual = round(($minutosUsados / $limiteMinutos) * 100, 1);
        $this->timestamp = now()->toIso8601String();
        
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array 
    {

        return[

            new PrivateChannel('responsavel.' . $this->responsavelId)  // ← PrivateChannel

        ];
    }
    
    public function broadcastAs()
    {
        return 'tempo.atualizado';
    }

    
    public function broadcastWith()
    {
        $status = 'normal';
        $cor = 'success';
        
        if ($this->percentual >= 90) {
            $status = 'critical';
            $cor = 'danger';
        } elseif ($this->percentual >= 70) {
            $status = 'warning';
            $cor = 'warning';
        }

        return [
            'aluno_id' => $this->alunoId,
            'minutos_usados' => $this->minutosUsados,
            'limite_minutos' => $this->limiteMinutos,
            'percentual' => $this->percentual,
            'status' => $status,
            'cor' => $cor,
            'timestamp' => $this->timestamp
        ];
    }

}

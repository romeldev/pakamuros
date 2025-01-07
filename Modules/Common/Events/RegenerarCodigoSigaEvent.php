<?php

namespace Modules\Common\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RegenerarCodigoSigaEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $progreso;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($progreso)
    {
        $this->progreso = $progreso;
    }

    public function broadcastAs()
    {
        return 'regenerar-codigo-siga';
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('common');
    }
}

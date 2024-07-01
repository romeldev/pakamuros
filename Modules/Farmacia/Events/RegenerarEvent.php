<?php

namespace Modules\Farmacia\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Farmacia\Http\Resources\RegeneracionResource;

class RegenerarEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $registro;
    public $accion;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($registro, String $accion)
    {
        $this->registro = RegeneracionResource::make($registro)->resolve();
        $this->accion = $accion;
    }

    public function broadcastAs()
    {
        return 'regenerar';
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('farmacia');
    }
}

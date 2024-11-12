<?php

namespace Modules\Farmacia\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Farmacia\Http\Resources\RegeneracionListResource;

class RegenerarEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $registro;
    public $accion;
    public $total;
    public $actual;
    public $item;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($registro, String $accion, $total = 0, $actual = 0, $item = null)
    {
        $this->registro = RegeneracionListResource::make($registro)->resolve();
        $this->accion = $accion;
        $this->total = $total;
        $this->actual = $actual;
        $this->item = $item;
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

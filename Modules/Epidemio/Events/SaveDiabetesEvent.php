<?php

namespace Modules\Epidemio\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Epidemio\Http\Resources\Diabetes\DiabetesListResource;

class SaveDiabetesEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $registro;
    public $evento;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($registro, String $evento)
    {
        $this->registro = DiabetesListResource::make($registro);
        $this->evento = $evento;
    }

    public function broadcastAs()
    {
        return 'save-diabetes';
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('epidemio');
    }
}

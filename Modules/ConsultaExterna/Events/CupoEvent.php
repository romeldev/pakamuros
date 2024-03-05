<?php
namespace Modules\ConsultaExterna\Events;

use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;


class CupoEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $data;
    public $idUser;
    public $nombreEmpleado;
    //public $action;
    //public $digitoId;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($data, $idUser, $nombreEmpleado)
    {
        $this->data             =  $data;
        $this->idUser           = $idUser;
        $this->nombreEmpleado   = $nombreEmpleado;
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'cupo';
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('cupo');
    }
}

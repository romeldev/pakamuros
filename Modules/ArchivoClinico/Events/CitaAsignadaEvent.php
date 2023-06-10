<?php

namespace Modules\ArchivoClinico\Events;

use Illuminate\Queue\SerializesModels;
use Modules\ArchivoClinico\Models\CitaAsignada;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Modules\ArchivoClinico\Http\Resources\CitaAsignadaRes;

class CitaAsignadaEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $citaAsignada;
    public $action;
    public $digitoId;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(CitaAsignada $citaAsignada, $action = 'create')
    {
        $this->digitoId = $citaAsignada->digito->id;
        $this->citaAsignada = new CitaAsignadaRes($citaAsignada);
        $this->action = $action;
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'citaasignada';
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('archivoclinico');
    }
}

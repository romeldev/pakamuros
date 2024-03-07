<?php
namespace Modules\ConsultaExterna\Events;

use Illuminate\Queue\SerializesModels;
use Modules\ArchivoClinico\Models\CitaAsignada;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Modules\ArchivoClinico\Http\Resources\CitaAsignadaRes;
use Modules\ConsultaExterna\Models\Admision; 
use Modules\ConsultaExterna\Http\Resources\BuscarCitaResource;

class CitaEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $cita;
    public $action;
    //public $digitoId;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($cita, $action = 'create')
    {
        //$this->digitoId = $citaAsignada->digito->id;
        //$this->admision =  new BuscarCitaResource($admision);//new CitaAsignadaRes($citaAsignada);
        $this->cita =  $cita;
        $this->action = $action;
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'cita';
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('cita');
    }
}

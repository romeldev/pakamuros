<?php

namespace Modules\Emergencia\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Emergencia\Models\Interconsulta;

class NuevaSolicitudInterconsulta implements ShouldBroadcastNow
{
    use SerializesModels, Dispatchable;

    public $interconsulta;

    public $mensaje = "";

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Interconsulta $interconsulta)
    {
        $this->interconsulta = $interconsulta;

        $this->mensaje = "Nueva interconsulta solicitada por el servicio de ".$interconsulta->servicioS->Nombre." para la especialidad ".$interconsulta->especialidadR->Nombre.".";
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('laboratorio');
        // return [];
    }

    public function broadcastAs()
    {
        return 'nueva-solicitud-interconsulta';
    }
}

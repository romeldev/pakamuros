<?php

namespace Modules\Emergencia\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Emergencia\Models\Interconsulta;

class HandleInterconsulta implements ShouldBroadcastNow
{
    use SerializesModels, Dispatchable;

    public $interconsulta;

    public $mensaje = "";

    public $action = "";

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Interconsulta $interconsulta, $action)
    {
        $this->interconsulta = $interconsulta;

        $this->action = $action;

        if($action=='create') {
            $servicio = $this->clearPoints($interconsulta->servicio->Nombre);
            $this->mensaje = "Nueva interconsulta solicitada por el servicio de $servicio, para la especialidad de ".$interconsulta->especialidadSolicitada->Nombre.".";
        }

        if($action=='update') {
            $this->mensaje = "Se modificó la interconsulta con código $interconsulta->IdInterconsulta";
        }

        if($action=='delete') {
            $this->mensaje = "Se eliminó la interconsulta con código $interconsulta->IdInterconsulta";
        }
    }

    private function clearPoints($value){
        return str_replace('.', '', $value);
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
        return 'handle-interconsulta';
    }
}

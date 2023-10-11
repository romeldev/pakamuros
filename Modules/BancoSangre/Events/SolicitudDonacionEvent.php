<?php

namespace Modules\BancoSangre\Events;

use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Modules\BancoSangre\Http\Resources\BSSolicitudListResource;
use Modules\BancoSangre\Models\Solicitud;

class SolicitudDonacionEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    use SerializesModels;
    public $record;
    public $action;
    public $mssg;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Solicitud $solicitud, $fase = 'registro', $action = 'registro')
    {
        $postulante =  $solicitud->postulante->FullName;
        if ($action !== 'elimino'){
            $this->record = new BSSolicitudListResource($solicitud->refresh());
        }else{
            $this->record = $solicitud;
        }
        $this->action = $action;
        $mssg = '';
        switch ($fase) {
            case 'pre-donacion':
                $mssg = "Se $action datos de pre-donación: $postulante ";
                break;
            case 'examen-fisico':
                $mssg = "Se $action datos de examen físico: $postulante ";
                break;
            case 'cuestionario':
                $mssg = "Se $action datos de cuestionario: $postulante ";
                break;
            case 'precalificacion':
                $mssg = "Se $action datos de precalificación: $postulante ";
                break;
            default:
                $mssg = "Se $action datos de solicitud: $postulante ";
                break;
        }

        $this->mssg = $mssg;
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'solicituddonacion';
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('bs');
    }
}

<?php

namespace App\Events\Laboratorio;

use App\Models\OrdenLaboratorio;
use App\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrdenEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $orden;
    public $action;
    public $display_message;
    public $message;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Int $orden_id, String $action, Int $user_id, $display_message = true, $message = null)
    {
        if ($action === 'Eliminar') {
            $temp_orden = $message;
        } else {
            $temp_orden = OrdenLaboratorio::find($orden_id);
        }
        $temp_user = User::find($user_id);
        $temp_mssg = "";
        switch ($action) {
            case 'Registrar':
                $temp_mssg = "Registro una nueva orden";
                break;
            case 'Resultado':
                $temp_mssg = "Ingreso resultados en una orden";
                break;
            case 'Eliminar':
                $temp_mssg = "Elimino una orden";
                break;
            case 'ActualizoImpresion':
                $temp_mssg = "Actualizo el estado de impresion de una orden";
                break;
            case 'EditarExamenes':
                $temp_mssg = "Edito los examenes de una orden";
                if (count($message['added']) > 0) {
                    $temp_mssg = $temp_mssg . ", Agregando: ";
                    foreach ($message['added'] as $key => $add) {
                        $temp_mssg = $temp_mssg . " '" . $add . "',";
                    }
                }
                if (count($message['removed']) > 0) {
                    $temp_mssg = $temp_mssg . ", Eliminando: ";
                    foreach ($message['removed'] as $key => $rem) {
                        $temp_mssg = $temp_mssg . " '" . $rem . "',";
                    }
                }
                break;
            case 'Completo':
                $temp_mssg = "Completo la validación de una orden";
                break;

            default:
                $temp_mssg = "default";
                break;
        }
        $this->orden = $temp_orden->load('areas', 'tipoServicio');
        $this->action = $action;
        $this->display_message = $display_message;
        $this->message = $temp_user->Nombres . " " . $temp_user->ApellidoPaterno . " " . $temp_mssg;
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'ordenEvents';
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('laboratorio');
    }
}

<?php
// app/Events/Emergencia/EstanciaEvent.php
namespace Modules\Emergencia\Events;

use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Servicio;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EstanciaEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $action = "create"; // "SolicitudCama"
    public $message; // "Dr. Pérez solicita cama en Pediatría"
    public $servicio; // Nombre del servicio
    public $medico; // Nombre del médico
    public $userId; // ID del usuario que solicita

    // Dentro de EstanciaEvent.php
    public function __construct($servicioId, $medicoId, $userId, $action = "create", $pacienteNombre = null)
    {
        try {
            $servicio = Servicio::findOrFail($servicioId);
            $medico = Medico::findOrFail($medicoId);

            $this->action = $action;

            if ($action === "success" && $pacienteNombre) {
                // $this->message = "Se realizó una derivación en {$servicio->Nombre} por el Dr. {$medico->empleado->ApellidosNombres}. ES NECESARIO ASIGNAR CAMA al paciente {$pacienteNombre}.";
                $this->message = "ES NECESARIO ASIGNAR CAMA al paciente {$pacienteNombre} en {$servicio->Nombre}";
            } else {
                $this->message = "{$medico->empleado->ApellidosNombres} solicita CAMA en {$servicio->Nombre}";
            }

            $this->servicio = $servicio->Nombre;
            $this->medico = $medico->empleado->ApellidosNombres;
            $this->userId = $userId;

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Log::error("Error en EstanciaEvent - Servicio: $servicioId, Médico: $medicoId. Error: " . $e->getMessage());
            $this->message = "Solicitud de cama (datos incompletos)";
            $this->action = "error";
        }
    }


    public function broadcastOn()
    {
        return new PrivateChannel('derivacion'); // Canal privado
    }

    public function broadcastAs()
    {
        return 'estanciaEvents'; // Nombre del evento personalizado
    }
}
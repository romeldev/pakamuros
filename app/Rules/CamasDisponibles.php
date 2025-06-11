<?php

namespace App\Rules;

use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Servicio;
use Illuminate\Contracts\Validation\Rule;
use Modules\Emergencia\Events\EstanciaEvent;

class CamasDisponibles implements Rule
{
    public function passes($attribute, $value)
    {
        $servicio = Servicio::find($value);
        if (!$servicio) {
            \Log::warning("Servicio no encontrado: $value");
            return false;
        }

        $medicoId = request()->IdMedicoEnvia;
        $medico = Medico::find($medicoId);
        if (!$medico) {
            \Log::warning("Médico no encontrado: $medicoId");
            return false;
        }

        $hayCamas = $servicio->camasDisp()->where('IdEstadoCama', 1)->exists();
        
        if (!$hayCamas) {
            event(new EstanciaEvent($value, $medicoId, auth()->id()));
        }

        return $hayCamas;
    }

    public function message()
    {
        return 'No hay camas disponibles.';
    }
}
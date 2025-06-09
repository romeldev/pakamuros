<?php

namespace App\Rules;

use App\SIGH\Models\Common\Servicio;
use Illuminate\Contracts\Validation\Rule;

class CamasDisponibles implements Rule
{
    public function passes($attribute, $value)
    {
        $servicio = Servicio::find($value);
        
        if (!$servicio) {
            return false;
        }

        // Verifica si hay al menos 1 cama disponible (IdEstadoCama = 1)
        return $servicio->camas()
            ->where('IdEstadoCama', 1) // Estado "Disponible"
            ->exists();
    }

    public function message()
    {
        return 'No hay camas disponibles.';
    }
}
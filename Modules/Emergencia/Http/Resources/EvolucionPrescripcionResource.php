<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EvolucionPrescripcionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdPrescripcion' => $this->IdPrescripcion,
            'IdEvolucion' => $this->IdEvolucion,
            'Descripcion' => $this->Descripcion,

            'FechaEvolucion' => $this->evolucion->Fecha,
            'MedicoEvolucion' => $this->evolucion->medico->empleado->ApellidosNombres,
        ];
    }
}

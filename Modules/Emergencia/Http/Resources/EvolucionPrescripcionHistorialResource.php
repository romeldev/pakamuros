<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EvolucionPrescripcionHistorialResource extends JsonResource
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
            'IdEvolucion' => $this->IdEvolucion,
            'IdPrescripcion' => $this->prescripcion->IdPrescripcion,
            'Prescripcion' => $this->prescripcion->Descripcion,

            'EvolucionFecha' => $this->Fecha,
            'EvolucionMedico' => $this->medico->empleado->ApellidosNombres,
        ];
    }
}

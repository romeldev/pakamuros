<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PreAltaResource extends JsonResource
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
            'IdAlta' => $this->IdAlta,
            'IdAtencion' => $this->IdAtencion,
            'IdDestino' => $this->IdDestino,
            'IdTipo' => $this->IdTipo,
            'IdCondicion' => $this->IdCondicion,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            'Pronostico' => $this->Pronostico,
            'OpQuirurgicas' => $this->OpQuirurgicas,
            'Fecha' => $this->Fecha,
        ];
    }
}

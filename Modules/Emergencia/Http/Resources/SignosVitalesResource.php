<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SignosVitalesResource extends JsonResource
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
            'IdSigno' => $this->IdSigno,
            'IdIngreso' => $this->IdIngreso,
            'Presion' => $this->Presion,
            'Temp' => $this->Temp,
            'Peso' => $this->Peso,
            'Talla' => $this->Talla,
            'Pulso' => $this->Pulso,
            'Sato2' => $this->Sato2,
            'Fc' => $this->Fc,
            'Fr' => $this->Fr,
            'PresionSistolica' => $this->PresionSistolica,
            'PresionDiastolica' => $this->PresionDiastolica,
            'PresionDiastolica' => $this->PresionDiastolica,
            'Presion' => $this->Presion,
            'FechaCreacion' => $this->FechaCreacion,
            'Pab' => $this->Pab,
        ];
    }
}

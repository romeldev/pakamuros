<?php

namespace Modules\Procedimiento\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TriajeCeResource extends JsonResource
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
            'Fecha' => $this->TriajeFecha ?? $this->Fecha,
            'Edad' => $this->TriajeEdad,
            'Presion' => $this->TriajePresion ?? $this->Presion,
            'Talla' => $this->TriajeTalla ?? $this->Talla,
            'Temp' => $this->TriajeTemperatura ?? $this->Temp,
            'Peso' => $this->TriajePeso ?? $this->Peso,
            'Pulso' => $this->TriajePulso ?? $this->Pulso,
            'Fr' => $this->TriajeFrecRespiratoria ?? $this->Fr,
            'Fc' => $this->TriajeFrecCardiaca ?? $this->Fc,
            'SatO2' => $this->TriajeSaturacion ?? $this->Sato2,
            'Pab' => $this->TriajePab ?? $this->Pab,
            'CondicionMaterna' => $this->CondicionMaterna,
        ];
    }
}

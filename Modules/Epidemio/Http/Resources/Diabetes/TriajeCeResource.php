<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;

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
            'Fecha' => $this->TriajeFecha,
            'IdTipoEdad' => $this->atencion->IdTipoEdad,
            'Edad' => $this->atencion->Edad,
            'IdTipoSexo' => $this->paciente->IdTipoSexo,
            // 'Edad' => $this->TriajeEdad,
            'Presion' => $this->TriajePresion,
            'Talla' => $this->TriajeTalla,
            'Temp' => $this->TriajeTemperatura,
            'Peso' => $this->TriajePeso,
            'Pulso' => $this->TriajePulso,
            'Fr' => $this->TriajeFrecRespiratoria,
            'Fc' => $this->TriajeFrecCardiaca,
            'SatO2' => $this->TriajeSaturacion,
            'TriajePab' => $this->TriajePab,
        ];
    }
}

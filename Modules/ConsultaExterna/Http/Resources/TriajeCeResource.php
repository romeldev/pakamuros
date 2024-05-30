<?php

namespace Modules\ConsultaExterna\Http\Resources;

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
            'Edad' => $this->TriajeEdad,
            'Presion' => $this->TriajePresion,
            'Talla' => $this->TriajeTalla,
            'Temp' => $this->TriajeTemperatura,
            'Peso' => $this->TriajePeso,
            'Pulso' => $this->TriajePulso,
            'Fr' => $this->TriajeFrecRespiratoria,
            'Fc' => $this->TriajeFrecCardiaca,
            'SatO2' => $this->TriajeSaturacion,
<<<<<<< HEAD
             'CondicionMaterna' => $this->CondicionMaterna,
=======
            'CondicionMaterna' => $this->CondicionMaterna,
>>>>>>> 66e020afcdcaf705d3175b3f9263d60df13cbe1c
        ];
    }
}

<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SignoVitalResource extends JsonResource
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
            'IdSignoVital' => $this->IdSignoVital,
            'IdAtencion' => $this->IdAtencion,
            'Presion' => $this->Presion,
            'Temp' => $this->Temp,
            'Peso' => $this->Peso,
            'Talla' => $this->Talla,
            'Pulso' => $this->Pulso,
            'Sato2' => $this->Sato2,
            'Fc' => $this->Fc,
            'Fr' => $this->Fr,
            'Fecha' => $this->Fecha,
            'IdUsuario' => $this->IdUsuario,
            'PresionSistolica' => $this->PresionSistolica,
            'PresionDiastolica' => $this->PresionDiastolica,

            // Relations
            'Usuario' => $this->Usuario->ApellidosNombres,
            'IdEvolucion' => $this->Evolucion? $this->Evolucion->IdEvolucion: null,
        ];
    }
}

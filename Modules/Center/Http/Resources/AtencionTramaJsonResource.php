<?php

namespace Modules\Center\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionTramaJsonResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'FechaAtencion' => $this->FechaHoraEgreso,
            'Servicio' => $this->ServicioEgreso->Nombre,
            'NumeroHistoria' => $this->Paciente->NumeroHistoria,
            'ApellidosNombres' => $this->Paciente->ApellidosNombres,
            'Estado' => $this->TramaJson->Estado,
            'Trama' => $this->TramaJson,
        ];
    }
}

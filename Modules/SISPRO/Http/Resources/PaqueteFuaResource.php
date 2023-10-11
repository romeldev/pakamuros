<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaqueteFuaResource extends JsonResource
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
            'IdFua' => $this->IdFua,
            'Numero' => $this->Numero,
            'FechaAtencion' => $this->FechaAtencion,
            'Paciente' => $this->ApellidosNombres,
            'Servicio' => $this->CodigoPrestacion,
            'Periodo' => $this->Periodo,
            'Estado' => $this->Estado,
        ];
    }
}

<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\RecetaFarmResource;

class EvolucionRecetaResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdEvolucion' => $this->IdEvolucion,
            'IdAtencion' => $this->IdAtencion,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,
            'IdServicio' => $this->IdServicio,
            'Servicio'  => $this->Servicio->Nombre,
            'IdMedico' => $this->IdMedico,
            'RecetasFarm' =>  RecetaFarmResource::collection($this->RecetasFarm),
            'Fecha' => $this->Fecha,
        ];
    }
}

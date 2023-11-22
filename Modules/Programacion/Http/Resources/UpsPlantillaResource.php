<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UpsPlantillaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdUpsPlantilla'=> $this->IdUpsPlantilla,
            'Denominacion'=> $this->Denominacion,
            'CodigoSuSalud'=> $this->CodigoSuSalud,
        ];
    }
}

<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UpsResource extends JsonResource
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
            'IdUps'=> $this->IdUps,
            'IdUpsPlantilla'=> $this->IdUpsPlantilla,
            'IdDepartamento'=> $this->IdDepartamento,
            //relaciones
            'NombreUps'=> $this->UpsPlantilla->Denominacion, 
        ];
    }
}

<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProvinciaResource extends JsonResource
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
            'idProvincia'=> $this->idtipo,
            'Nombre'=> $this->Nombre,
            'idDepartamento'=> $this->idDepartamento,
           
        ];
    }
}

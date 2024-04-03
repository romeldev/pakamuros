<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DistritoResource extends JsonResource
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
            'IdDistrito'=> $this->IdDistrito,
            'Nombre'=> $this->Nombre,
            'IdProvincia'=> $this->IdDistrito,
           
        ];
    }
}

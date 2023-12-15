<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TipoServicioResource extends JsonResource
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
            'IdTipoServicio'=> $this->IdTipoServicio, 
            'Descripcion'=> $this->Descripcion, 
            'Abreviatura'=> $this->Abreviatura, 
            'Color'=> $this->Color, 
        ];
    }
}

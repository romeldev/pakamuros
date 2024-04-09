<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TipoSubsectorResource extends JsonResource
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
            'IdTipoSubsector'=> $this->IdTipoSubsector,
            'Descripcion'=> $this->Descripcion,
           
        ];
    }
}

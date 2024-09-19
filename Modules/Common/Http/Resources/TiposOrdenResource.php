<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TiposOrdenResource extends JsonResource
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
            'IdTipoOrden' => $this->IdTipoOrden,
            'Descripcion' => $this->Descripcion,

        ];
    }
}

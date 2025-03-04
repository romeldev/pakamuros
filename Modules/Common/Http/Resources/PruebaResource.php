<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PruebaResource extends JsonResource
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
            'IdPrueba' => $this->IdPrueba,
            'Descripcion' => $this->Descripcion,
            'FechaRegistro' => $this->FechaRegistro,

        ];
    }
}


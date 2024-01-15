<?php

namespace Modules\Common\Http\Resources\Search;

use Illuminate\Http\Resources\Json\JsonResource;

class CentroPobladoResource extends JsonResource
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
            'IdCentroPoblado' => $this->IdCentroPoblado,
            'Nombre' => $this->Nombre,

            'IdDistrito' => $this->Distrito->IdDistrito,
            'Distrito' => $this->Distrito->Nombre,
        ];
    }
}

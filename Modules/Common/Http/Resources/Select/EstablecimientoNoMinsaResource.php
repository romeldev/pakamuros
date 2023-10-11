<?php

namespace Modules\Common\Http\Resources\Select;

use Illuminate\Http\Resources\Json\JsonResource;

class EstablecimientoNoMinsaResource extends JsonResource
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
            'IdEstablecimiento' => $this->IdEstablecimientoNoMinsa,
            'Codigo' => $this->codigo,
            'Nombre' => $this->Nombre,
            'IdDistrito' => $this->IdDistrito,
            'Distrito' => $this->Distrito->Nombre,
        ];
    }
}

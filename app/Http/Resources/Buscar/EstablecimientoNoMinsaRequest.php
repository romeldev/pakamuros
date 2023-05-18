<?php

namespace App\Http\Resources\Buscar;

use Illuminate\Http\Resources\Json\JsonResource;

class EstablecimientoNoMinsaRequest extends JsonResource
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
            'IdEstablecimiento' => $this->IdEstablecimiento,
            'Codigo' => $this->codigo,
            'Nombre' => $this->Nombre,
            'Ubigeo' => $this->IdDistrito,
            'Direccion' => $this->Dirección,
        ];
    }
}

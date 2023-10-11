<?php

namespace App\Http\Resources\Buscar;

use Illuminate\Http\Resources\Json\JsonResource;

class IEOldResource extends JsonResource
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
            'Codigo' => $this->IEQW_V_CODIGOCOLEGIO,
            'Nombre' => $this->IEQW_V_NOMBREIE,
            'Ubigeo' => $this->IEQW_V_UBIGEOIE_NOMBRE,
            'Direccion' => $this->IEQW_V_DIRECCIONIE,
        ];
    }
}

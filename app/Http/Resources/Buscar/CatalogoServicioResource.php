<?php

namespace App\Http\Resources\Buscar;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoServicioResource extends JsonResource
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
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'Precios' => $this->Precios->map(function($precio) {
                return  [
                    'IdTipoFinanciamiento' => $precio->IdTipoFinanciamiento,
                    'PrecioUnitario' => $precio->PrecioUnitario,
                ];
            }),
        ];
    }
}

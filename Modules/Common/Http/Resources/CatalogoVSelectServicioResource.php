<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoVSelectServicioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $precio = $this->Precios->first();
        return [
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'Precio' => $precio ? $precio->PrecioUnitario : 0,
            'TipoProducto' => $this->TipoProducto,
            'TipoProductoSismed' => $this->TipoProductoSismed,
        ];
    }
}

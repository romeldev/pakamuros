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
        $precio = $this->Precios->first();
        return [
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre2,
            'Precio' => $precio? $precio->PrecioUnitario : 0,
            'Precios' => $this->Precios,
            'CodigoCpt' => $this->CodigoCpt,
        ];
    }
}

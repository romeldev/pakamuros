<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ValorizacionBuscarProductoResource extends JsonResource
{
    public function toArray($request)
    {   
        $precio = $this->Precios->first();
        return [
            'IdProducto' => $this->IdProducto,
            'Codigo' => trim($this->Codigo),
            'Nombre' => trim($this->Nombre),
            'Precio' => $precio ? $precio->PrecioUnitario : 0,
        ];
    }
}

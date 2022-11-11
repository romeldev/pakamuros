<?php

namespace Modules\Repo\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoPaqueteResource extends JsonResource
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
            'IdFactPaquete' => $this->idFactPaquete,
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Descripcion,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'TipoPaquete' => $this->TipoPaquete,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'Precio' => $this->Precio,
            'Importe' => $this->Importe,
            'items' => $this->items->map(function($item) {
                return [
                    'Codigo' => $item->Codigo,
                    'Nombre' => $item->Nombre,
                    'Importe' => $item->Importe,
                    'Precio' => $item->Precio,
                    'Codigo' => $item->Codigo,
                    'IdProducto' => $item->idProducto,
                    'IdPuntoCarga' => $item->idPuntoCarga,
                    'Cantidad' => $item->Cantidad,
                ];
            })
        ];
    }
}

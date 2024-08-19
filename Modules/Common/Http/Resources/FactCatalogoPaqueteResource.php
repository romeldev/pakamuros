<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FactCatalogoPaqueteResource extends JsonResource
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
            'idFactPaquete' => $this->idFactPaquete,
            'idPuntoCarga' => $this->idPuntoCarga,
            'idProducto' => $this->idProducto,

            'Cantidad' => $this->Cantidad,
            'Precio' => $this->Precio,

            'Importe' => $this->Importe,

        ];
    }
}

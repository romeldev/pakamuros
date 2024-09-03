<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FactCatalogoProductoResource extends JsonResource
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
            'idPuntoCarga' => $this->idPuntoCarga,
            'idProducto' => $this->idProducto,
            'nombreProducto'=>$this->productoServicios->Nombre,
            'Precio' => number_format($this->serviciosHosp->PrecioUnitario, 2, '.', ''), // Formatea a 2 decimales

        ];
    }
}

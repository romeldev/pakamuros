<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FactCatalogoBienInsumoResource extends JsonResource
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

            'idPuntoCarga' => 5,
            'idProducto' => $this->IdProducto,
            'CodigoDet' => $this->Codigo,
            'nombreProducto'=>$this->Nombre,
            // 'precioUnitario' => $this->preciosU->PrecioUnitario,
            'Precio' => number_format($this->preciosU->pluck('PrecioUnitario')->first(), 3, '.', ''), // Formateo a 2 decimales


        ];
    }
}

<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SrvOrdenPagoDetalleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $servicio = needle($this->servicio);
        return [
            'IdOrdenPago'     => $this->idOrdenPago,
            'IdProducto'      => $this->idProducto,
            'Cantidad'        => $this->Cantidad,
            'PrecioUnitario'  => moneyFormat($this->Precio),
            'Precio'          => moneyFormat($this->Precio),
            'Total'           => moneyFormat($this->Total),
            //BIEN
            'Codigo'          => $servicio->Codigo,
            'Nombre'          => $servicio->Nombre,
        ];
    }
}

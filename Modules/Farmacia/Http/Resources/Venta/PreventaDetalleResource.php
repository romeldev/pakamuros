<?php

namespace Modules\Farmacia\Http\Resources\Venta;

use Illuminate\Http\Resources\Json\JsonResource;

class PreventaDetalleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdProducto'    => $this->idProducto,
            'Codigo'        => $this->bien->Codigo,
            'Nombre'        => $this->bien->Nombre,
            'SaldoFarm'     => $this->bien->saldos->sum('cantidad'),
            'Cantidad'      => $this->Cantidad,
            'Precio'        => $this->Precio,
            'Total'         => $this->Importe,
            'Item'          => $this->item,
        ];
    }
}

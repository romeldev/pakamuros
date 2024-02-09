<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleShowResource extends JsonResource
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
            'Cantidad'      => $this->cantidad,
            'Precio'        => $this->precio,
            'Total'         => $this->total,
            'MovNumero'     => $this->MovNumero,
            'MovTipo'       => $this->MovTipo,
            // 'CantidadDevuelta'  => $this->devoluciones->sum('CantidadAdevolver'),
            'IdOrden'           => $this->ordenBien->idOrden ?? null,
            'BienesFinanciados' => $this->BienesFinanciados,
        ];
    }
}

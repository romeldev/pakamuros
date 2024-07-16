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
            '_Saldos'        => $this->bien->saldos->map(function ($saldo) {
                return  [
                    'IdTipoSalidaBienInsumo' => $saldo->IdTipoSalidaBienInsumo,
                    'Precio' => $saldo->Precio,
                    'IdAlmacen' => $saldo->idAlmacen,
                    'Almacen' => $saldo->Almacen->descripcion,
                    'Cantidad' => $saldo->cantidad,
                    'IdProducto' => $saldo->idProducto,
                    'Text' => "($saldo->cantidad) - {$saldo->Almacen->descripcion}"
                ];
            }),
            'Cantidad'      => $this->Cantidad,
            'Precio'        => $this->Precio,
            'Total'         => $this->Importe,
            'Item'          => $this->item,
        ];
    }
}

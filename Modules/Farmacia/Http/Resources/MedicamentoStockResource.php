<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MedicamentoStockResource extends JsonResource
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

        $SaldosFarm = $this->Saldos->where('idAlmacen', $request->IdFarmacia);

        return [
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'SaldoFarm' => $SaldosFarm->sum('cantidad'),
            'StockGeneral' => $this->Saldos->sum('cantidad'),
            'Precio' => $precio? $precio->PrecioUnitario : 0,

            '_Saldos' => $this->Saldos,
            '_SaldosFarm' => $this->Saldos,

            // 'Precios' => $this->Precios->map(function($precio) {
            //     return  [
            //         'IdTipoFinanciamiento' => $precio->IdTipoFinanciamiento,
            //         'PrecioUnitario' => $precio->PrecioUnitario,
            //     ];
            // }),

            // 'Saldos' => $this->Saldos->map(function($saldo) {
            //     return  [
            //         'IdAlmacen' => $saldo->idAlmacen,
            //         'Cantidad' => $saldo->cantidad,
            //         'Precio' => $saldo->Precio,
            //     ];
            // }),

            'TipoProducto' => $this->TipoProducto,
            'TipoProductoSismed' => $this->TipoProductoSismed,
        ];
    }
}

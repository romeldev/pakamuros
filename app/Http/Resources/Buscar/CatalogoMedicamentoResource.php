<?php

namespace App\Http\Resources\Buscar;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoMedicamentoResource extends JsonResource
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
        //$SaldosFarm = $this->Saldos->where('idAlmacen', $request->IdFarmacia);
        $SaldosFarm = $this->Saldos->whereIn('idAlmacen', $request->IdsFarmacia);

        return [
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'SaldoFarm' => $SaldosFarm->sum('cantidad'),
            'StockGeneral' => $this->Saldos->sum('cantidad'),
            'Precio' => $precio? $precio->PrecioUnitario : 0,

            '_Saldos' => $this->Saldos->map(function ($saldo) {
                return  [
                    'IdTipoSalidaBienInsumo' => $saldo->IdTipoSalidaBienInsumo,
                    'Precio' => $saldo->Precio,
                    'idAlmacen' => $saldo->idAlmacen,
                    'Almacen' => $saldo->Almacen->descripcion,
                    'cantidad' => $saldo->cantidad,
                    'idProducto' => $saldo->idProducto,
                    'Text' => "($saldo->cantidad) - {$saldo->Almacen->descripcion}"
                ];
            }),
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
            'EsControlado' => $this->EsControlado,
        ];
    }
}

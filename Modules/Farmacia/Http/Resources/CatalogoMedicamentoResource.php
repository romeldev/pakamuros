<?php

namespace Modules\Farmacia\Http\Resources;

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

        $SaldosFarm = $this->Saldos->where('idAlmacen', $request->IdFarmacia);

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
            'TipoProducto' => $this->TipoProducto,
            'TipoProductoSismed' => $this->TipoProductoSismed,
            'EsControlado' => $this->EsControlado,
        ];
    }
}

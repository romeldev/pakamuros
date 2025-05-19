<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoMedicamentoLoteResource extends JsonResource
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

        $SaldosFarm = $this->SaldosDetallados->where('idAlmacen', $request->IdFarmacia);
        // dd($this->SaldosDetallados->toArray());

        return [
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'SaldoFarm' => $SaldosFarm->sum('Cantidad'),
            'StockGeneral' => $this->Saldos->sum('Cantidad'),
            'Precio' => $precio? $precio->PrecioUnitario : 0,

            '_Saldos' => $this->SaldosDetallados->map(function ($saldo) {
                return  [
                    'IdTipoSalidaBienInsumo' => $saldo->IdTipoSalidaBienInsumo,
                    'Precio' => $saldo->Precio,
                    'idAlmacen' => $saldo->idAlmacen,
                    'Almacen' => $saldo->Almacen->descripcion,
                    'cantidad' => $saldo->Cantidad,
                    'idProducto' => $saldo->idProducto,
                    'Lote' => $saldo->Lote,
                    'FechaVencimiento' => $saldo->FechaVencimiento,
                    'RegistroSanitario' => $saldo->RegistroSanitario,
                    'Text' => "($saldo->Cantidad) - {$saldo->Almacen->descripcion}"
                ];
            }),
            '_SaldosFarm' => $this->Saldos,
            'TipoProducto' => $this->TipoProducto,
            'TipoProductoSismed' => $this->TipoProductoSismed,
        ];
    }
}

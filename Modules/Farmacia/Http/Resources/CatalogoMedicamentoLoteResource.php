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
            'StockGeneral' => $this->SaldosDetallados->sum('Cantidad'),
            'Precio' => $precio ? $precio->PrecioUnitario : 0,

            '_Saldos' => $this->SaldosDetallados->map(function ($saldo) {
                return  $this->processSaldo($saldo);
            }),
            '_SaldosFarm' => $SaldosFarm->map(function ($saldo) {
                return  $this->processSaldo($saldo);
            }),
            'TipoProducto' => $this->TipoProducto,
            'TipoProductoSismed' => $this->TipoProductoSismed,
        ];
    }

    private function processSaldo($saldo)
    {
        return [
            'IdTipoSalidaBienInsumo' => $saldo->IdTipoSalidaBienInsumo,
            'Precio' => $saldo->Precio,
            'IdAlmacen' => $saldo->idAlmacen,
            'Almacen' => $saldo->Almacen->descripcion,
            'Cantidad' => $saldo->Cantidad,
            'IdProducto' => $saldo->idProducto,
            'Lote' => $saldo->Lote,
            'FechaVencimiento' => optional($saldo->FechaVencimiento)->format('Y-m-d'),
            'RegistroSanitario' => $saldo->RegistroSanitario,
            'Text' => "($saldo->Cantidad) - {$saldo->Almacen->descripcion}"
        ];
    }
}

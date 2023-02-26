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
        $saldoFarmacia = $this->Saldos->firstWhere('idAlmacen', $request->IdFarmacia);

        return [
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'SaldoCantidad' => $saldoFarmacia? $saldoFarmacia->cantidad: 0,
            'SaldoPrecio' => $saldoFarmacia? $saldoFarmacia->Precio: 0,
            'StockGeneral' => $this->Saldos->sum('cantidad'),

            'Precios' => $this->Precios->map(function($precio) {
                return  [
                    'IdTipoFinanciamiento' => $precio->IdTipoFinanciamiento,
                    'PrecioUnitario' => $precio->PrecioUnitario,
                ];
            }),
            
            'Saldos' => $this->Saldos->map(function($saldo) {
                return  [
                    'IdAlmacen' => $saldo->idAlmacen,
                    'Cantidad' => $saldo->cantidad,
                    'Precio' => $saldo->Precio,
                ];
            }),
        ];
    }
}

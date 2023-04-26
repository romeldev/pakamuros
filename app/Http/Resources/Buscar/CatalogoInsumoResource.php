<?php

namespace App\Http\Resources\Buscar;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoInsumoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $SaldosFarm = $this->Saldos->where('idAlmacen', $request->IdFarmacia);

        return [
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'SaldoFarm' => $SaldosFarm->sum('cantidad'),
            'StockGeneral' => $this->Saldos->sum('cantidad'),
        ];
    }
}

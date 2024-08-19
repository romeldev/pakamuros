<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SaldoLoteCalcResource extends JsonResource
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
            'IdProducto'         => $this->idProducto,
            'IdAlmacen'          => $this->IdAlmacen,
            'Saldo'             => (float)$this->Saldo,
            'Ingreso'           => (float)$this->Ingreso,
            'Egreso'            => (float)$this->Egreso,
            'Codigo'            => trim($this->Codigo),
            'Lote'              => trim($this->Lote),
            'TipoSalida'        => $this->TipoSalida,
            'FechaVencimiento'  => dateFormat($this->FechaVencimiento),
            'Insumo'            => capitalize($this->Insumo),
            'Almacen'           => capitalize($this->Almacen),
        ];
    }
}

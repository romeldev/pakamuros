<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FarmPreVentaDetalleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $bien = needle($this->bien);
        return [
            'IdPreventa'    => $this->idPreventa,
            'IdProducto'    => $this->idProducto,
            'Item'          => $this->item,
            'Cantidad'      => $this->Cantidad,
            'Precio'        => $this->Precio,
            'PrecioUnitario'  => formatMoney($this->Precio),
            'Total'           => formatMoney($this->Importe),
            'Importe' => $this->Importe,
            //BIEN
            'Codigo' => $bien->Codigo,
            'Nombre' => $bien->Nombre,
            'saldos' => $bien->saldos,
            //ADD
            'RegistroSanitario' => $this->RegistroSanitario,
            'Lote'              => $this->Lote,
            'FechaVencimiento'  => optional($this->FechaVencimiento)->format('Y-m-d'),
        ];
    }
}

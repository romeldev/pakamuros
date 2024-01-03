<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleProductoConLotesResource extends JsonResource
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
            'IdProducto'                => $this->idProducto,
            'Codigo'                    => $this->bien->Codigo,
            'Nombre'                    => $this->bien->Nombre,
            'Lote'                      => $this->bien->Nombre,
            'FechaVencimiento'          => $this->bien->Nombre,
            'IdTipoSalidaBienInsumo'    => $this->bien->Nombre,
            'Saldo'                     => $this->bien->saldos->sum('cantidad'),
            'Cantidad'                  => $this->Cantidad,
            'Precio'                    => $this->Precio,
            'Total'                     => $this->Importe,
        ];
    }
}

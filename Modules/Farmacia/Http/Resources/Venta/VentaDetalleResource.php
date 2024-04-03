<?php

namespace Modules\Farmacia\Http\Resources\Venta;

use Illuminate\Http\Resources\Json\JsonResource;

class VentaDetalleResource extends JsonResource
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
            'Lote'                      => $this->Lote,
            'FechaVencimiento'          => optional($this->FechaVencimiento)->format('Y-m-d'), // 'Y-m-d
            'IdTipoSalidaBienInsumo'    => $this->IdTipoSalidaBienInsumo,
            'TipoSalida'                => $this->TipoSalida->tipo,
            'RegistroSanitario'         => $this->RegistroSanitario,
            'Codigo'                    => $this->Bien->Codigo,
            'Nombre'                    => $this->Bien->Nombre,
            'SaldoFarm'                 => $this->Bien->Saldos->sum('cantidad'),
            'Cantidad'                  => $this->Cantidad,
            'Precio'                    => $this->Precio,
            'Total'                     => $this->Total,
        ];
    }
}

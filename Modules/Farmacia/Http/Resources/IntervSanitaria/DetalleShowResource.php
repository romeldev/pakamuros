<?php

namespace Modules\Farmacia\Http\Resources\IntervSanitaria;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleShowResource extends JsonResource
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
            'Item'          => $this->Item,
            'IdProducto'    => $this->idProducto,
            'Codigo'        => $this->Bien->Codigo,
            'Nombre'        => $this->Bien->Nombre,
            'SaldoFarm'     => $this->SaldosLoteView->sum('Cantidad'),
            'Cantidad'      => $this->Cantidad,
            'Precio'        => $this->Precio,
            'Total'         => $this->Total,
            'MovNumero'     => $this->MovNumero,
            'MovTipo'       => $this->MovTipo,
            'Lote'          => $this->Lote,
            'DocumentoNumero'   => $this->DocumentoNumero,
            'RegistroSanitario' => $this->RegistroSanitario,
            'FechaVencimiento'  => $this->FechaVencimiento->format('Y-m-d'),
            'IdOrden'           => $this->ordenBien->idOrden ?? null,
            'BienesFinanciados' => $this->BienesFinanciados,
            'IdTipoSalidaBienInsumo'    => $this->IdTipoSalidaBienInsumo,
            'TipoSalidaBienInsumo'      => $this->tipoSalida->tipo,
        ];
    }
}

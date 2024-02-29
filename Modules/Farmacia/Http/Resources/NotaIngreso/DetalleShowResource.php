<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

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
        $saldo = $this->bien->saldos->where('Cantidad', '>', 0)->sum('Cantidad');
        return [
            'Item'          => $this->Item,
            'IdProducto'    => $this->idProducto,
            'Codigo'        => $this->bien->Codigo,
            'Nombre'        => $this->bien->Nombre,
            'SaldoFarm'     => $this->bien->saldos->sum('cantidad'),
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

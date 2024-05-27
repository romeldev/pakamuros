<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

use Illuminate\Http\Resources\Json\JsonResource;

class MovDetalleVentaLightResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $ventaDetalle = $this->ventaDetalle;
        return [
            'Item'          => $this->Item,
            'MovNumero'     => $this->MovNumero,
            'MovTipo'       => $this->MovTipo,
            'Lote'              => $this->Lote,
            'FechaVencimiento'  => $this->FechaVencimiento->format('Y-m-d'),
            'Cantidad'          => $this->Cantidad,
            'Precio'            => $this->Precio,
            'Total'             => $this->Total,
            'RegistroSanitario' => $this->RegistroSanitario,
            'DocumentoNumero'   => $this->DocumentoNumero,
            'IdProducto'        => $this->idProducto,
            'IdTipoSalidaBienInsumo'    => $this->IdTipoSalidaBienInsumo,
            'TipoSalidaBienInsumo'      => $this->tipoSalida->tipo,
            //Relaciones
            'Codigo'        => $this->bien->Codigo,
            'Nombre'        => $this->bien->Nombre,
            'SaldoFarm'     => $this->bien->saldos->sum('cantidad'),
            // 'IdOrden'       => $ventaDetalle->ordenBien->idOrden ?? null,
            // 'BienesFinanciados' => $ventaDetalle->BienesFinanciados,
        ];
    }

    public function devolucionesDetalles($devoluciones)
    {
        $items = [];
        foreach ($devoluciones as $key => $item) {
            $values = MovDetalleValueResource::collection($item->detalles)->resolve();
            $items = array_merge($items, $values);
        }
        return $items;
    }
}

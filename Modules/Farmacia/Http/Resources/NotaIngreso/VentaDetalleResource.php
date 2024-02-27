<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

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
        $movDetail = $this->movDetalles->first();
        // $cantDevuelta = $this->devoluciones->sum('CantidadAdevolver');
        $cantDevuelta = 0;
        return [
            'IdProducto'    => $this->idProducto,
            'Cantidad'      => $this->cantidad,
            'Precio'        => $this->precio,
            'Total'         => $this->total,
            'MovNumero'     => $this->MovNumero,
            'MovTipo'       => $this->MovTipo,
            //Relaciones
            'Codigo'        => $this->bien->Codigo,
            'Nombre'        => $this->bien->Nombre,
            'SaldoFarm'     => $this->bien->saldos->sum('cantidad'),
            'IdOrden'                   => $this->ordenBien->idOrden ?? null,
            'BienesFinanciados'         => $this->BienesFinanciados,
            'IdTipoSalidaBienInsumo'    => $movDetail->IdTipoSalidaBienInsumo,
            'TipoSalidaBienInsumo'      => $movDetail->tipoSalida->tipo,
            'Lote'                     => implode(', ', $this->movDetalles->pluck('LoteTrim')->unique()->values()->toArray()),
            'MovDetalles'               => MovDetalleValueResource::collection($this->movDetalles),
            'CantidadDevuelta'          => $cantDevuelta,
            'Devuelto'                  => $this->cantidad - $cantDevuelta == 0 ? true : false,
            'DevolucionDetalles'        => $this->devolucionesDetalles(),
        ];
    }

    public function devolucionesDetalles()
    {
        $items = [];
        foreach ($this->devoluciones as $key => $item) {
            $values = MovDetalleValueResource::collection($item->detalles)->resolve();
            $items = array_merge($items, $values);
        }
        return $items;
    }
}

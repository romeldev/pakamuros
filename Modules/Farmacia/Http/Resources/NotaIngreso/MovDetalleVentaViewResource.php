<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

use Illuminate\Http\Resources\Json\JsonResource;

class MovDetalleVentaViewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $devoluciones = $this->Devoluciones->where('idProducto', $this->idProducto);
        $devoluciones = $devoluciones->map(function ($item) {
            $item->Detalles = $item->Detalles->where('Lote', $this->Lote);
            return $item;
        });
        $cantDevuelta = $devoluciones->sum(function ($item) {
            return $item->Detalles->sum('Cantidad');
        });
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
            'FechaDocumento'    => $this->fechaCreacion->format('Y-m-d H:i'),
            'IdProducto'        => $this->idProducto,
            'AlmacenOrigen'     => $this->Origen->descripcion,
            'IdAlmanceOrigen'   => $this->IdAlmanceOrigen,
            'IdTipoSalidaBienInsumo'    => $this->IdTipoSalidaBienInsumo,
            'TipoSalidaBienInsumo'      => $this->TipoSalida->tipo,
            //Relaciones
            'Codigo'        => $this->Codigo,
            'Nombre'        => $this->Nombre,
            'SaldoFarm'     => $this->Saldos->sum('cantidad'),
            'IdOrden'       => $this->idOrden ?? null,
            // 'BienesFinanciados' => $this->BienesFinanciados,
            'CantidadDevuelta'  => $cantDevuelta,
            'DevolucionDetalles' => $this->devolucionesDetalles($devoluciones),
        ];
    }

    public function devolucionesDetalles($devoluciones)
    {
        $items = [];
        foreach ($devoluciones as $key => $item) {
            $values = MovDetalleValueResource::collection($item->Detalles)->resolve();
            $items = array_merge($items, $values);
        }
        return $items;
    }
}

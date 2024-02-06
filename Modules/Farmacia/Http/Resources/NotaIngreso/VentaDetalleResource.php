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
        return [
            'IdProducto'    => $this->idProducto,
            'Codigo'        => $this->bien->Codigo,
            'Nombre'        => $this->bien->Nombre,
            'SaldoFarm'     => $this->bien->saldos->sum('cantidad'),
            'Cantidad'      => $this->cantidad,
            'Precio'        => $this->precio,
            'Total'         => $this->total,
            'MovNumero'     => $this->MovNumero,
            'MovTipo'       => $this->MovTipo,
            'IdReceta'      => $this->venta->idReceta,
            'TipoFinanciamiento'=> $this->venta->tipoFinanciamiento->Descripcion,
            'AlmacenDestino'    => $this->venta->movimiento->destino->descripcion,
            'AlmacenOrigen'     => $this->venta->movimiento->origen->descripcion,
            'DocumentoNumero'   => $this->venta->movimiento->DocumentoNumero,
            'FechaDocumento'    => $this->venta->movimiento->fechaCreacion->format('Y-m-d H:i'),
            'CantidadDevuelta'  => $this->devoluciones->sum('CantidadAdevolver'),
            'IdOrden'           => $this->ordenBien->idOrden ?? null,
        ];
    }
}

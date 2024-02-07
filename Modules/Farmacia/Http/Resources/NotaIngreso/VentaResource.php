<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

use Illuminate\Http\Resources\Json\JsonResource;

class VentaResource extends JsonResource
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
            'MovNumero'     => $this->movNumero,
            'MovTipo'       => $this->movTipo,
            "TipoVenta"     => $this->tipoVenta,
            'IdReceta'              => $this->idReceta,
            'IdTipoFinanciamiento'  => $this->idTipoFinanciamiento,
            'TipoFinanciamiento'    => $this->tipoFinanciamiento->Descripcion,
            'AlmacenDestino'        => $this->movimiento->destino->descripcion,
            'AlmacenOrigen'         => $this->movimiento->origen->descripcion,
            'DocumentoNumero'       => $this->movimiento->DocumentoNumero,
            'FechaDocumento'        => $this->movimiento->fechaCreacion->format('Y-m-d H:i'),
            "Detalles"      => VentaDetalleResource::collection($this->detalles),
            "RazonSocial"   => $this->ordenBien->comprobantePago->RazonSocial ?? null,
            "IdOrden"       => $this->ordenBien->idOrden ?? null,
            // 'Orden'         => $this->ordenBien
        ];
    }
}

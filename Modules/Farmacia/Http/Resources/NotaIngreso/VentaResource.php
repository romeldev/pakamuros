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
            "Detalles"      => VentaDetalleResource::collection($this->detalles),
            "RazonSocial"   => $this->ordenBien->comprobantePago->RazonSocial ?? null,
            "IdOrden"       => $this->ordenBien->idOrden ?? null,
            // 'Orden'         => $this->ordenBien
        ];
    }
}

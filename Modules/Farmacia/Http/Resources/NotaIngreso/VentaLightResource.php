<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

use Illuminate\Http\Resources\Json\JsonResource;

class VentaLightResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $detalles = $this->movDetalles->sortBy('Item');
        return [
            'MovNumero'     => $this->movNumero,
            'MovTipo'       => $this->movTipo,
            "TipoVenta"     => $this->tipoVenta,
            'IdReceta'              => $this->idReceta,
            'IdTipoFinanciamiento'  => $this->idTipoFinanciamiento,
            'TipoFinanciamiento'    => $this->tipoFinanciamiento->Descripcion,
            'IdAlmacenDestino'      => $this->movimiento->idAlmacenDestino,
            'IdAlmacenOrigen'       => $this->movimiento->idAlmacenOrigen,
            'AlmacenDestino'        => $this->movimiento->destino->descripcion,
            'AlmacenOrigen'         => $this->movimiento->origen->descripcion,
            'DocumentoNumero'       => $this->movimiento->DocumentoNumero,
            'FechaDocumento'        => $this->movimiento->fechaCreacion->format('Y-m-d H:i'),
            "Detalles"              => MovDetalleVentaLightResource::collection($detalles),
            // "RazonSocial"           => $this->ordenBien->comprobantePago->RazonSocial ?? null,
            // 'IdComprobantePago'     => $this->ordenBien->comprobantePago->IdComprobantePago ?? null,
            // "IdOrden"               => $this->ordenBien->idOrden ?? null,
            //aditionals
            "IdCuenta"      => $this->idCuentaAtencion,
            // 'IdPaciente'    => $this->atencion->IdPaciente ?? null,
        ];
    }
}

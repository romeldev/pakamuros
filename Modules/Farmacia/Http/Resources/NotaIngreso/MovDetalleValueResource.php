<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

use Illuminate\Http\Resources\Json\JsonResource;

class MovDetalleValueResource extends JsonResource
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
            'IdProducto'        => $this->idProducto,
            'MovNumero'         => $this->MovNumero,
            'MovNumeroE'        => $this->MovNumeroE,
            'Lote'              => $this->Lote,
            'IdComprobante'     => $this->IdComprobante,
            'IdEstadoDevolucion' => $this->IdEstadoDevolucion,
            'FechaVencimiento'  => $this->FechaVencimiento->format('Y-m-d'),
            'Cantidad'          => $this->CantidadAdevolver,
            'CantidadAdevolver' => $this->CantidadAdevolver,
            'RegistroSanitario' => $this->RegistroSanitario,
            'DocumentoNumero'   => $this->DocumentoNumero
        ];
    }
}

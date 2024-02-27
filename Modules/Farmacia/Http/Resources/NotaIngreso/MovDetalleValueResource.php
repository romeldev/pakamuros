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
            'Lote'              => $this->LoteTrim,
            'FechaVencimiento'  => $this->FechaVencimiento->format('Y-m-d'),
            'Cantidad'          => $this->Cantidad,
            'Precio'            => $this->Precio,
            'Total'             => $this->Total,
            'RegistroSanitario' => $this->RegistroSanitario,
            'DocumentoNumero'   => $this->DocumentoNumero
        ];
    }
}

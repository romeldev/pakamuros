<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TipoFinanciamientoResource extends JsonResource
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
            'IdTipoFinanciamiento'      => $this->IdTipoFinanciamiento,
            'Descripcion'               => $this->Descripcion,
            'TipoVenta'                 => $this->tipoVenta,
            'SeImprimeComprobante'      => $this->SeImprimeComprobante,
            'EsFuenteFinanciamiento'    => $this->EsFuenteFinanciamiento,
            'GeneraPago'                => $this->GeneraPago,
            'CajaTipoComprobante'           => $this->cajaTipoComprobante->Descripcion ?? null,
        ];
    }
}

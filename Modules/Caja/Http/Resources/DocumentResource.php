<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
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
            'value' => $this->IdTipoComprobante,
            'text' => $this->tipoComprobante->Descripcion,
            'IdCaja' => $this->IdCaja,
            'IdTipoComprobante' => $this->IdTipoComprobante,
            'tipoComprobanteText' => $this->tipoComprobante->Descripcion,
            'NroSerie' => $this->NroSerie,
            'NroDocumento' => $this->NroDocumento,
            'NroDocumentoInicial' => $this->NroDocumentoInicial,
            'NroDocumentoFinal' => $this->NroDocumentoFinal,
            'SeImprime' => $this->SeImprime,
            'FacturaSinIGV' => $this->FacturaSinIGV,
        ];
    }
}

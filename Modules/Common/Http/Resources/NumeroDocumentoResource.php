<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NumeroDocumentoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            // 'IdNumDocumento' => $this->IdNumDocumento,
            'IdTipoComprobante' => $this->IdTipoComprobante,
            'nombreComprobante' => $this->tipoComprobante->Descripcion,
            'IdCaja' => $this->IdCaja,
            // 'nombreCaja' => $this->cajaCaja->Descripcion,

            'NroSerie' => $this->NroSerie,
            'NroDocumento' => $this->NroDocumento,
            'NroDocumentoInicial' => $this->NroDocumentoInicial,
            'NroDocumentoFinal' => $this->NroDocumentoFinal,
            'SeImprime' => $this->SeImprime,
            'FacturaSinIGV' => $this->FacturaSinIGV,

        ];
    }
}

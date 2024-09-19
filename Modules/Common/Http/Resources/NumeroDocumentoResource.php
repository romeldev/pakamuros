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
            'idNumDocumento' => $this->idNumDocumento,
            'IdCajaCaja' => $this->IdCajaCaja,
            'IdTipoComprobante' => $this->IdTipoComprobante,

            'nroSerie' => $this->nroSerie,
            'nroDocumento' => $this->nroDocumento,
            'nroDocInicial' => $this->nroDocInicial,
            'nroDocFinal' => $this->nroDocFinal,
            'seImprime' => $this->seImprime,
            'facturaSinIGV' => $this->facturaSinIGV,

        ];
    }
}

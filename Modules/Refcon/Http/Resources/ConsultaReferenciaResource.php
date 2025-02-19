<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsultaReferenciaResource extends JsonResource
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
            'CodigoEstado' => $this->IdEstado,
            'Estado' => $this->Estado->only(['IdEstado', 'Color', 'Descripcion']),
            'IdReferencia' => $this->IdReferencia,
            'NumeroReferencia' => $this->NumeroReferencia,
            'UpssOrigen' => $this->UpssOrigen->only(['Codigo', 'Descripcion']),
            'UpssDestino' => $this->UpssDestino->only(['Codigo', 'Descripcion']),
            'IpressOrigen' => $this->IpressOrigen->only(['IdEstablecimiento', 'Codigo', 'Nombre', 'CodigoSusalud']),
            'Documento' => $this->Documento->only(['Codigo', 'Descripcion']),
            'NumeroDocumento' => $this->NumeroDocumento,
            'Especialidad' => $this->Especialidad,
            'FechaEnvio' => $this->FechaEnvio,
        ];
    }
}

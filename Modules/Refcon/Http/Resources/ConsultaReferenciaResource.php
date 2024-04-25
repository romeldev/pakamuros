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
            'UpsOrigen' => $this->UpsOrigen->only(['IdUps', 'Codigo', 'Descripcion']),
            'UpsDestino' => $this->UpsDestino->only(['IdUps', 'Codigo', 'Descripcion']),
            'EstabOrigen' => $this->EstabOrigen->only(['IdEstablecimiento', 'Codigo', 'Nombre']),
            'TipoDocumento' => $this->TipoDocumento->only(['IdTipoDocumento', 'Descripcion']),
            'NumeroDocumento' => $this->NumeroDocumento,
            'Especialidad' => $this->Especialidad,
            'FechaEnvio' => $this->FechaEnvio,
        ];
    }
}

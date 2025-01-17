<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudDiagnosticoResource extends JsonResource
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
            'Descripcion' => $this->Diagnostico->Descripcion,
            'Codigo' => $this->Codigo,
            'CodigoTipoDx' => $this->CodigoTipoDx,
            'TipoDx' => $this->TipoDx->Descripcion,
        ];
    }
}

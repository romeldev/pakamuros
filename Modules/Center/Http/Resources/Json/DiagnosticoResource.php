<?php

namespace Modules\Center\Http\Resources\Json;

use Illuminate\Http\Resources\Json\JsonResource;

class DiagnosticoResource extends JsonResource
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
            'tipo' => $this->SubClasificacionDx->Codigo,
            'ciex_codigo' => $this->Diagnostico->Codigo,
        ];
    }
}

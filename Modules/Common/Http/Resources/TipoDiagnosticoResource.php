<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TipoDiagnosticoResource extends JsonResource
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
            'IdTipoDiagnostico' => $this->IdTipoDiagnostico,
            'Descripcion' => $this->Descripcion,
            'Codigo' => $this->Codigo,

        ];
    }
}

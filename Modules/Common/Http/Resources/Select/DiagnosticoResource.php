<?php

namespace Modules\Common\Http\Resources\Select;

use Illuminate\Http\Resources\Json\JsonResource;

class DiagnosticoResource extends JsonResource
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
            'IdDiagnostico' => $this->IdDiagnostico,
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Descripcion,
        ];
    }
}

<?php

namespace Modules\Common\Http\Resources\Search;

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
            'CodigoCIE10' => $this->CodigoCIE10,
            'Descripcion' => $this->Descripcion,
            'text' => $this->Text,
        ];
    }
}

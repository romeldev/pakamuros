<?php

namespace Modules\CentroQuirurgico\Http\Resources;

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
            'value' => $this->IdDiagnostico,
            'text' => "({$this->CodigoCIE10}) {$this->Descripcion}",
            'IdDiagnostico' => $this->IdDiagnostico,
            'CodigoCIE10' => $this->CodigoCIE10,
            'Disabled' => !$this->EsActivo,
        ];
    }
}

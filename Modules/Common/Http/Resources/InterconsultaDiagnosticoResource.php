<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaDiagnosticoResource extends JsonResource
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
            'IdInterconsultaDiagnostico' => $this->IdInterconsultaDiagnostico,
            'IdInterconsulta' => $this->IdInterconsulta,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdSubclasificacionDx' => $this->IdSubclasificacionDx,
            'Tipo' => $this->Tipo,
        ];
    }
}

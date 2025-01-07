<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AdmisionDiagnosticoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {   
        $diagnostico = $this->Diagnostico;
        return [
            'IdDiagnostico' => $this->IdDiagnostico,
            'Nombre' => $diagnostico->CodigoCIE10.' '.$diagnostico->Descripcion,
            'IdClasificacionDx' => $this->IdClasificacionDx,
            'IdSubClasificacionDx' => $this->IdSubclasificacionDx,

        ];
    }
}

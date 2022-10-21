<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionDiagnosticoResource extends JsonResource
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
            'IdAtencionDiagnostico' => $this->IdAtencionDiagnostico,
            'IdAtencion' => $this->IdAtencion,
            'IdClasificacionDx' => $this->IdClasificacionDx,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdSubclasificacionDx' => $this->IdSubclasificacionDx,
            'labConfHIS' => $this->labConfHIS,
            'GrupoHIS' => $this->GrupoHIS,
            'SubGrupoHIS' => $this->SubGrupoHIS,

            'diagnostico' => $this->diagnostico->Descripcion,
            'CodigoCIE10' => trim($this->diagnostico->CodigoCIE10),
        ];
    }
}

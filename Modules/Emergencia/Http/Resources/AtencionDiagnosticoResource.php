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
            'IdVisitaMedica' => $this->IdVisitaMedica,
            'IdAtencion' => $this->IdAtencion,
            'IdClasificacionDx' => $this->IdClasificacionDx,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdSubClasificacionDx' => $this->IdSubclasificacionDx,
            'labConfHIS' => $this->labConfHIS,
            'GrupoHIS' => $this->GrupoHIS,
            'SubGrupoHIS' => $this->SubGrupoHIS,
            'IdOrdenDx' => $this->idordenDx,

            'Diagnostico' => $this->diagnostico->Descripcion,
            'Codigo' => trim($this->diagnostico->CodigoCIE10),

            'SubClasificacionDx' => $this->subClasificacionDx->Descripcion,
            'OrdenDx' => $this->ordenDx->Descripcion,
        ];
    }
}

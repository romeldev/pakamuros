<?php

namespace Modules\ConsultaExterna\Http\Resources;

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
            'IdSubClasificacionDx' => (int) $this->IdSubclasificacionDx,
            'labConfHIS' => $this->labConfHIS,
            'labConfHIS2' => $this->labConfHIS2,
            'labConfHIS3' => $this->labConfHIS3,
            'GrupoHIS' => $this->GrupoHIS,
            'SubGrupoHIS' => $this->SubGrupoHIS,
            'IdOrdenDx' => $this->idordenDx,

            'Diagnostico' => $this->Diagnostico->Descripcion,
            'Codigo' => $this->Diagnostico->Codigo,
            'CodigoSis' => $this->Diagnostico->CodigoSis,

            'SubClasificacionDx' => $this->SubClasificacionDx->Descripcion,
            'OrdenDx' => $this->OrdenDx->Descripcion,
        ];
    }
}

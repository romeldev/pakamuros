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
        //dd($this->GrupoHIS);
        return [
            'IdAtencionDiagnostico' => $this->IdAtencionDiagnostico,
            'IdAtencion' => $this->IdAtencion,
            'IdClasificacionDx' => $this->IdClasificacionDx,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdSubClasificacionDx' => (int) $this->IdSubclasificacionDx,
            'labConfHIS' => $this->labConfHIS,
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

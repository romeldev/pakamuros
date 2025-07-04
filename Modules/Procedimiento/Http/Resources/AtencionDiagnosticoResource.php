<?php

namespace Modules\Procedimiento\Http\Resources;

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
    {   //dd($this->SubClasificacionDx);
        return [
            'IdAtencionDiagnostico' => $this->IdAtencionDiagnostico ?? $this->IdOrdenDiagnostico,
            'IdOrdenDiagnostico' => $this->IdOrdenDiagnostico,
            'IdAtencion' => $this->IdAtencion,
            'IdClasificacionDx' => $this->IdClasificacionDx,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdSubClasificacionDx' => $this->IdSubclasificacionDx,
            'labConfHIS' => $this->labConfHIS,
            //'alex2' => $this->SubClasificacionDx->Descripcion,

            'IdHisLab' => $this->IdHisLab,
            'IdHisLab2' => $this->IdHisLab2,
            'IdHisLab3' => $this->IdHisLab3,

            'HisLab' => $this->HisLab,
            'HisLab2' => $this->HisLab2,
            'HisLab3' => $this->HisLab3,
            
            'GrupoHIS' => $this->GrupoHIS,
            'SubGrupoHIS' => $this->SubGrupoHIS,
            'IdOrdenDx' => $this->idordenDx,

            'Diagnostico' => $this->Diagnostico->Descripcion,
            'Codigo' => $this->Diagnostico->Codigo,
            'CodigoSis' => $this->Diagnostico->CodigoSis,
            'CodigoHis' => $this->Diagnostico->CodigoHis,

            'SubClasificacionDx' => $this->SubClasificacionDx->Descripcion,
            'SubClasificacionDx' => $this->SubClasificacionDx->Descripcion,
            'OrdenDx' => $this->OrdenDx->Descripcion,

            'LabNumeric' => $this->getValorNumeric(1),
            'Lab2Numeric' => $this->getValorNumeric(2),
            'Lab3Numeric' => $this->getValorNumeric(3),
        ];
    }

    private function getValorNumeric($num){
        $array = explode(';', $this->ValorNumericoLabs);
        return $array[$num-1] ?? null;
    }
}

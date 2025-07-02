<?php

namespace Modules\General\Http\Resources;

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
            'CodigoCIE2004' => trim($this->CodigoCIE2004),
            'Descripcion' => trim($this->Descripcion),
            'IdCapitulo' => $this->IdCapitulo,
            'IdGrupo' => $this->IdGrupo,
            'IdCategoria' => $this->IdCategoria,
            'CodigoExportacion' => $this->CodigoExportacion,
            'CodigoCIE9' => $this->CodigoCIE9,
            'CodigoCIE10' => trim($this->CodigoCIE10),
            'Gestacion' => $this->Gestacion,
            'Morbilidad' => $this->Morbilidad,
            'Intrahospitalario' => $this->Intrahospitalario,
            'Restriccion' => $this->Restriccion,
            'EdadMaxDias' => $this->EdadMaxDias,
            'EdadMinDias' => $this->EdadMinDias,
            'IdTipoSexo' => $this->IdTipoSexo,
            'ClaseDxHIS' => $this->ClaseDxHIS,
            'DescripcionMINSA' => trim($this->DescripcionMINSA),
            'codigoCIEsinPto' => trim($this->codigoCIEsinPto),
            'FechaInicioVigencia' => $this->FechaInicioVigencia,
            'EsActivo' => $this->EsActivo,
            'CorreccionHis' => $this->CorreccionHis,
            'CodigoSis' => $this->CodigoSis,
            'Validado' => $this->Validado,
            'IdTipoActividad' => $this->IdTipoActividad,
            'PerCapita' => $this->PerCapita,
            'CodigoHis' => $this->CodigoHis,
        ];
    }
}

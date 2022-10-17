<?php

namespace Modules\Laboratorio\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionDiariaResources extends JsonResource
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
            'IdOrdenLaboratorio'        => $this->IdOrdenLaboratorio,
            'id_atencion'               => $this->id_atencion,
            'TipoReferencia'            => $this->TipoReferencia,
            'EstadoImpresion'           => $this->EstadoImpresion,
            'NroDocumento'              => $this->NroDocumento,
            'NroHistoriaClinica'        => $this->NroHistoriaClinica,
            'ApellidosNombres'          => $this->ApellidosNombres,
            'Sexo'                      => $this->Sexo,
            'Edad'                      => $this->Edad,
            'OlFechaCreacion'           => $this->OlFechaCreacion,
            'ExFechaCreacion'           => $this->ExFechaCreacion,
            'TipoSeguro'                => $this->TipoSeguro,
            'IdProcedencia'             => $this->IdProcedencia,
            'DescripcionProcedencia'    => $this->DescripcionProcedencia,
            'TIPO_SERVICIO'             => $this->TIPO_SERVICIO,
            'IdServicio'                => $this->IdServicio,
            'DescripcionServicio'       => $this->DescripcionServicio,
            'DescripcionMedicoTratante' => $this->DescripcionMedicoTratante,
            'examen'                    => $this->examen,
            'area_lab'                  => $this->area_lab,
        ];
        return parent::toArray($request);
    }
}

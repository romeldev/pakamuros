<?php

namespace Modules\Laboratorio\Http\Resources\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class OrdenResultResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $paciente = $this->Paciente;
        return [
            'IdOrdenLaboratorio'    => $this->IdOrdenLaboratorio,
            'ApellidosNombres'      => $this->ApellidosNombres,
            'NroDocumento'          => $this->NroDocumento,
            'NroHistoriaClinica'    => $this->NroHistoriaClinica,
            'Sexo'                  => $this->Sexo,
            'Edad'                  => $this->Edad,
            'Estado'                => $this->Estado,
            'EstadoColor'           => $this->Estado == 'Ingresado' ? 'primary' : ($this->Estado == 'Procesando' ? 'warning' : "success"),
            'EstadoImpresion'       => $this->EstadoImpresion,
            'NumeroImpresion'       => $this->NumeroImpresion == 0 ? null : $this->NumeroImpresion . ' Impreso',
            'EstadoColorImpresion'  => $this->EstadoImpresion == 'Impreso' ? 'error' : '',
            'FechaCreacion'         => $this->FechaCreacion,
            'DescripcionServicio'   => $this->DescripcionServicio,
            'DescripcionProcedencia'=> $this->DescripcionProcedencia,
            'Areas'                 => $this->Areas->unique('IdAreaLaboratorio')->sortBy('Nombre'),
            'EtapaVidaValDet'       => $paciente ?  $paciente->EtapaVidaLaboratorio : 'indefinido',
            'SexoValDet'            => $this->Sexo === 'Femenino' ? 'mujer' : 'hombre',
        ];
    }
}

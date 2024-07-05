<?php

namespace Modules\Laboratorio\Http\Resources\v1;

use App\Http\Resources\CAtencionResource;
use Illuminate\Http\Resources\Json\JsonResource;

class OrdenListResources extends JsonResource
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
            'IdOrdenLaboratorio'    => $this->IdOrdenLaboratorio,
            'TipoReferencia'        => $this->TipoReferencia,
            'CodigoReferencia'      => $this->CodigoReferencia,
            'IdCuenta'              => $this->id_atencion,
            'IdReceta'              => $this->IdReceta,
            'ApellidosNombres'      => $this->ApellidosNombres,
            'NroDocumento'          => $this->NroDocumento,
            'NroHistoriaClinica'    => $this->NroHistoriaClinica,
            'Sexo'                  => $this->Sexo,
            'Edad'                  => $this->Edad,
            'Estado'                => $this->Estado,
            'EstadoColor'           => $this->Estado == 'Completado' ? 'success' : ($this->Estado == 'Ingresado' ? 'primary' : ($this->Estado == 'Procesando' ? 'warning' : "error")),
            // 'RequierePago'          => optional($this->FuenteFinanciamiento->TipoFinanciamiento)->GeneraPago ?? false,
            'EstadoImpresion'       => $this->EstadoImpresion,
            'NumeroImpresion'       => $this->NumeroImpresion == 0 ? null : $this->NumeroImpresion . ' Impreso',
            'EstadoColorImpresion'  => $this->EstadoImpresion == 'Impreso' ? 'error' : '',
            'FechaCreacion'         => $this->FechaCreacion,
            'DescripcionServicio'   => $this->DescripcionServicio,
            'DescripcionProcedencia' => $this->DescripcionProcedencia,
            'TipoServicio'          => $this->TipoServicio,
            'CustomViews'           => $this->CustomViews,
            'GeneraPago'            => $this->FuenteFinanciamiento->EsUsadoEnCaja,
            'Areas'                 => $this->Areas->map(function ($area) {
                return [
                    'IdAreaLaboratorio' => $area->IdAreaLaboratorio,
                    'Nombre'            => $area->Nombre,
                ];
            })->unique('IdAreaLaboratorio')->sortBy('Nombre')->toArray(),
        ];
    }
}

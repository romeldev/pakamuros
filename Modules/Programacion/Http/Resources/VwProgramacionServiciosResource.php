<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VwProgramacionServiciosResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdPeriodoProgramacion'=> $this->IdPeriodoProgramacion,
            'Anio'=> $this->Anio,
            'Mes'=> $this->Mes,
            'PeriodoProgramacion'=> $this->PeriodoProgramacion,
            'IdDepartamento'=> $this->IdDepartamento,
            'DenominacionDepartamento'=> $this->DenominacionDepartamento,
            'IdUps'=> $this->IdUps,
            'IdUpsPlantilla'=> $this->IdUpsPlantilla,
            'DenominacionUpsPlantilla'=> $this->DenominacionUpsPlantilla,
            'CodigoSuSalusUpsPlantilla'=> $this->CodigoSuSalusUpsPlantilla,
            'IdServicio'=> $this->IdServicio,
            'DenominacionServicio'=> $this->DenominacionServicio,
            'IdServicioPlantilla'=> $this->IdServicioPlantilla,
            'DenominacionServicioPlantilla'=> $this->DenominacionServicioPlantilla,
            'CodigoSuSaludServicioPlantilla'=> $this->CodigoSuSaludServicioPlantilla,
            'IdTipoServicio'=> $this->IdTipoServicio,
            'DescripcionTipoServicio'=> $this->DescripcionTipoServicio,
            'Programaciones'=> $this->Programaciones,    
        ];
    }
}

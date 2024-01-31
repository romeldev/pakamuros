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
            'DenominacionUps'=> $this->DenominacionUps,
            'CodigoSuSalusUps'=> $this->CodigoSuSalusUps,
            'IdEspecialidad'=> $this->IdEspecialidad,
            'DenominacionServicio'=> $this->DenominacionServicio,
            'IdServicioCatalogo'=> $this->IdServicioCatalogo,
            'DenominacionServicioCatalogo'=> $this->DenominacionServicioCatalogo,
            'CodigoSuSaludServicioCatalogo'=> $this->CodigoSuSaludServicioCatalogo,
            'IdTipoServicio'=> $this->IdTipoServicio,
            'DescripcionTipoServicio'=> $this->DescripcionTipoServicio,
            'Programaciones'=> $this->Programaciones,    
        ];
    }
}

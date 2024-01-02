<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PeriodoProgramacionResource extends JsonResource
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
            'FechaInicio'=>  $this->FechaInicio,
            'FechaCierre'=>  $this->FechaCierre,
            'Abierto'=>  $this->Abierto,               
            'AnioMes'=>$this->AnioMes,

            'Color'=>$this->Consultorio->Color,
        ];
    }
}

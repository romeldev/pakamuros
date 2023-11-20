<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProgramacionAsistencialResource extends JsonResource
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
            'IdProgramacionAsistencial'=> $this->IdProgramacionAsistencial,
            'Fecha'=> $this->Fecha,
            'HoraInicio'=> $this->HoraInicio->format('H:i'),
            'HoraFin'=>  $this->HoraFin->format('H:i'),
            'FechaRegistro'=>  $this->FechaRegistro,
            'TiempoPromedioAtencion'=>  $this->TiempoPromedioAtencion,
            'IdConsultorio'=> $this->IdConsultorio,
            'IdMedico'=> $this->IdMedico,
            'IdTurno'=>  $this->IdTurno,
            'IdPeriodoProgramacion'=>$this->IdPeriodoProgramacion,            
            'IdEstadosRegistroProgramacion'=>  $this->IdEstadosRegistroProgramacion,            
            //relaciones
            'NombreConsultorio'=> $this->Consultorio->Denominacion,
            'NombreServicio'=> $this->Consultorio->Servicio->Denominacion,
            'NombreUps'=> $this->Consultorio->Servicio->Ups->UpsPlantilla->Denominacion,
            'NombreDepartamento'=> $this->Consultorio->Servicio->Ups->Departamento->Denominacion,
            'Periodo'=> $this->PeriodoProgramacion->AnioMes,

        ];
    }
}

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
            'Fecha'=> $this->Fecha->format('Y-m-d'),
            'HoraInicio'=> $this->HoraInicio->format('H:i'),
            'HoraFin'=>  $this->HoraFin->format('H:i'),
            'FechaRegistro'=>  $this->FechaRegistro,
            'TiempoPromedioAtencion'=>  $this->TiempoPromedioAtencion,
            'IdConsultorio'=> $this->IdConsultorio,
            'IdMedico'=> $this->IdMedico,
            'IdTurno'=>  $this->IdTurno,
            'IdPeriodoProgramacion'=>$this->IdPeriodoProgramacion,            
            'IdEstadoRegistroProgramacion'=>  $this->IdEstadoRegistroProgramacion,            
            //relaciones
            'NombreConsultorio'=> $this->Consultorio->Denominacion,
            'NombreServicio'=> $this->Consultorio->Servicio->Denominacion,   
            'IdServicio'=> $this->Consultorio->Servicio->IdServicio,    
            'NombreUps'=> $this->Consultorio->Servicio->Ups->UpsPlantilla->Denominacion,
            'IdUps'=> $this->Consultorio->Servicio->Ups->IdUps,
            'NombreDepartamento'=> $this->Consultorio->Servicio->Ups->Departamento->Denominacion,
            'IdDepartamento'=> $this->Consultorio->Servicio->Ups->Departamento->IdDepartamento,
            'Periodo'=> $this->PeriodoProgramacion->AnioMes,
            'NombreMedico'=>$this->Medicos->DatosMedico,

        ];
    }
}

<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;


class ReporteCitasResource extends JsonResource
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
            'IdCita'=> $this->IdCita,
            'Fecha'=> $this->Fecha->format('Y-m-d'),
            'HoraInicio'=> $this->HoraInicio,
            'HoraFin'=> $this->HoraFin,
            'IdPaciente'=> $this->IdPaciente,
            // 'Fecha'=> $this->Fecha->format('Y-m-d'),
            'IdEstadoCita'=> $this->IdEstadoCita,           
            'IdAtencion'=>  $this->IdAtencion,
            'IdMedico'=> $this->IdMedico,
            'IdEspecialidad'=> $this->IdEspecialidad,
            'IdServicio'=>  $this->IdServicio,
            'IdProgramacion'=>  $this->IdProgramacion,
            'IdProducto'=>  $this->IdProducto,
            'FechaSolicitud'=>  $this->FechaSolicitud,
            'HoraSolicitud'=>  $this->HoraSolicitud,
            'EsCitaAdicional'=>  $this->EsCitaAdicional,
            'FechaReferencia'=>  $this->FechaReferencia,
           
            // 'TiempoPromedioAtencion'=>  $this->TiempoPromedioAtencion,
            // 'HoraFinProgramacion'=>  $this->HoraFinProgramacion,  
            // 'IdPeriodoProgramacion'=>$this->IdPeriodoProgramacion, 
            //relaciones
            'NombreConsultorio'=> $this->Servicios->Nombre,
            'NombreServicio'=> $this->Servicios->Especialidades->Nombre,   
           // 'IdServicio'=> $this->Servicios->Especialidades->IdEspecialidad,    
            // 'NombreUps'=> $this->Servicios->Especialidades->Ups->Denominacion,
            // 'IdUps'=> $this->Servicios->Especialidades->Ups->IdUps,
            // 'NombreDepartamento'=> $this->Servicios->Especialidades->DepartamentoHospital->Denominacion,
            // 'IdDepartamento'=> $this->Servicios->Especialidades->DepartamentoHospital->IdDepartamento,            
            // 'Periodo'=> $this->PeriodoProgramacion->AnioMes,
            'NombreMedico'=>$this->Medico->DatoMedico,
            // 'Citas'=>$this->Citas,
            // 'Color'=>$this->Servicios->Color,

        ];
    }
}


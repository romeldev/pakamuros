<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;


class ProgramacionMedicaResource extends JsonResource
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
            'IdProgramacion'=> $this->IdProgramacion,
            'IdMedico'=> $this->IdMedico,
            'IdDepartamento'=> $this->IdDepartamento,
            'Fecha'=> $this->Fecha->format('Y-m-d'),
            'HoraInicio'=> $this->HoraInicio,           
            'HoraFin'=>  $this->HoraFin,
            'IdTipoProgramacion'=> $this->IdTipoProgramacion,
            'Descripcion'=> $this->Descripcion,
            'IdTurno'=>  $this->IdTurno,
            'IdEspecialidad'=>  $this->IdEspecialidad,
            //'Color'=>  $this->Color,
            'IdServicio'=> $this->IdServicio,
            'IdTipoServicio'=> $this->IdTipoServicio,
            'FechaReg'=>  $this->FechaReg,
            'TiempoPromedioAtencion'=>  $this->TiempoPromedioAtencion,
            'HoraFinProgramacion'=>  $this->HoraFinProgramacion,  
            'IdPeriodoProgramacion'=>$this->IdPeriodoProgramacion, 
            //relaciones
            'NombreConsultorio'=> $this->Servicios->Nombre,
            //'NombreServicio'=> $this->Servicios->Especialidades->Nombre,   
           // 'IdServicio'=> $this->Servicios->Especialidades->IdEspecialidad,    
            'NombreUps'=> $this->Servicios->Especialidades->Ups->Denominacion,
            'IdUps'=> $this->Servicios->Especialidades->Ups->IdUps,
            'NombreDepartamento'=> $this->Servicios->Especialidades->DepartamentoHospital->Denominacion,
            'IdDepartamento'=> $this->Servicios->Especialidades->DepartamentoHospital->IdDepartamento,            
            'Periodo'=> $this->PeriodoProgramacion->AnioMes,
            'NombreMedico'=>$this->Medico->DatoMedico,
            'Citas'=>$this->Citas,
            'Color'=>$this->Servicios->Color,

            //nuevo campo
            'IdActividad' => $this->IdActividad,
        ];
    }
}


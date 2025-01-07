<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CuposTempResource extends JsonResource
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
            'Id' => $this->Id,
            'IdProgramacion' => $this->Programacion->IdProgramacion,
            'Especialidad'  => $this->Programacion->Especialidades->Nombre,
            'Servicio'  => $this->Programacion->Servicios->Nombre,
            'Medico'    => $this->Programacion->Medico->DatoMedico,
            'Empleado'  => $this->NombreEmpleado,
            'Fecha' => $this->Fecha->format('d/m/Y'),
            'HoraInicio' => $this->HoraInicio,
            'HoraFin'   => $this->HoraFin,
            'FechaRegistro' => $this->FechaRegistro->format('d/m/y'),
            'HoraRegistro'  => $this->HoraRegistro,
        ];
    }
}

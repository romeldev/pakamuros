<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProgramacionMedicaResource extends JsonResource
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
            'IdProgramacion' => $this->IdProgramacion,
            'IdMedico' => $this->IdMedico,
            'IdDepartamento' => $this->IdDepartamento,
            'Fecha' => $this->Fecha,
            'HoraInicio' => $this->HoraInicio,
            'HoraFin' => $this->HoraFin,
            'IdTipoProgramacion' => $this->IdTipoProgramacion,
            'Descripcion' => $this->Descripcion,
            'IdTurno' => $this->IdTurno,
            'IdEspecialidad' => $this->IdEspecialidad,
            'Color' => $this->Color,
            'IdServicio' => $this->IdServicio,
            'SincronizaLab' => $this->Servicio->SincronizaLab,
            'RupturaAdscripcion' => $this->Servicio->RupturaAdscripcion,
            'GeneraOrden' => $this->Servicio->GeneraOrden,
            'IdTipoServicio' => $this->IdTipoServicio,
            'FechaReg' => $this->FechaReg,
            'TiempoPromedioAtencion' => $this->TiempoPromedioAtencion,
            'HoraFinProgramacion' => $this->HoraFinProgramacion,
            'IdPeriodoProgramacion' => $this->IdPeriodoProgramacion,
        ];
    }
}

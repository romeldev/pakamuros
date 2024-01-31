<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CitaProgramacionMedicaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $cupos = $this->Cupos;
        $cuposCount = count($cupos);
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
            'IdTipoServicio' => $this->IdTipoServicio,
            'FechaReg' => $this->FechaReg,
            'TiempoPromedioAtencion' => $this->TiempoPromedioAtencion,
            'HoraFinProgramacion' => $this->HoraFinProgramacion,
            'IdPeriodoProgramacion' => $this->IdPeriodoProgramacion,
            'CitasCount' => $this->citas_count,
            'CuposCount' => $cuposCount,
            'CuposFreeCount' => $cuposCount - (int)$this->citas_count,
            'text' => $this->Fecha->format('d-m-Y') . " ($this->HoraInicio  - $this->HoraFin) " . $this->Servicio->Nombre,
            // 'Test' => $this->programacionServicio
        ];
    }
}

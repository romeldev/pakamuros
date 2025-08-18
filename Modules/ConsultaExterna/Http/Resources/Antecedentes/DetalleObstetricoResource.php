<?php

namespace Modules\ConsultaExterna\Http\Resources\Antecedentes;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleObstetricoResource extends JsonResource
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
            'IdDetalleObstetrico' => $this->IdDetalleObstetrico,
            'IdPacienteAntecedente' => $this->IdPacienteAntecedente,
            'IdPaciente'   => $this->IdPaciente,
            'IdAtencion'         => $this->IdAtencion,
            'IdEmpleado'        => $this->IdEmpleado,
            'IdTipoAntecedente'   => $this->IdTipoAntecedente,
            'Codigo'     => $this->Codigo,
            'FUR'        => $this->FUR,
            'Gestaciones'        => $this->Gestaciones,
            'Parto'        => $this->Parto,
            'Preterminos'        => $this->Preterminos,
            'Abortos'        => $this->Abortos,
            'HijosVivos'        => $this->HijosVivos,
            'Resultado'        => $this->Resultado,
            'IdEstado'        => $this->IdEstado,
            'FechaCreacion'        => $this->FechaCreacion,
        ];
    }
}

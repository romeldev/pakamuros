<?php

namespace Modules\ConsultaExterna\Http\Resources\Antecedentes;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleAlergiaResource extends JsonResource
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
            'IdDetalleAlergia' => $this->IdDetalleAlergia,
            'IdPacienteAntecedente' => $this->IdPacienteAntecedente,
            'IdPaciente'   => $this->IdPaciente,
            'IdAtencion'         => $this->IdAtencion,
            'IdEmpleado'        => $this->IdEmpleado,
            'IdTipoAntecedente'   => $this->IdTipoAntecedente,
            'IdTipoAlergia'     => $this->IdTipoAlergia,
            'Codigo'        => $this->Codigo,
            'Descripcion'        => $this->Descripcion,
            'IdEstado'        => $this->IdEstado,
            'FechaCreacion'        => $this->FechaCreacion,
            'DescripcionAlergia' => $this->tipoAlergia ? $this->tipoAlergia->Descripcion : null,
         
        ];
    }
}

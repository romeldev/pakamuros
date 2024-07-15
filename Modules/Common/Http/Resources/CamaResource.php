<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CamaResource extends JsonResource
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
            'IdCama' => $this->IdCama,
            'Codigo' => trim($this->Codigo),
            'IdServicioPropietario' => $this->IdServicioPropietario,
            'IdServicioActual' => $this->IdServicioUbicacionActual,
            'IdTipo' => $this->IdTipo,
            'IdEstado' => $this->IdEstadoCama,
            'IdPaciente' => $this->IdPaciente,

            'Paciente' => new CamaPacienteResource($this->Paciente),
        ];
    }
}

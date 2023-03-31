<?php

namespace App\Http\Resources\Buscar;

use Illuminate\Http\Resources\Json\JsonResource;

class EmpleadoMedicoResource extends JsonResource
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
            'IdEmpleado' => $this->IdEmpleado,
            'ApellidosNombres' => $this->ApellidosNombres,
            'Planilla' => $this->CodigoPlanilla,
            'IdMedico' => $this->Medico->IdMedico,
            'Colegiatura' => $this->Medico->Colegiatura,
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BuscarEmpleadoMedicoResource extends JsonResource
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
            'CodigoPlanilla' => $this->CodigoPlanilla,
            'DNI' => trim($this->DNI),

            'IdMedico' => $this->Medico->IdMedico,
            'Colegiatura' => trim($this->Medico->Colegiatura),
        ];
    }
}

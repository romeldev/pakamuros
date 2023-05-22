<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RepoMedicoResource extends JsonResource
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
            'IdMedico' => $this->IdMedico,
            'Colegiatura' => $this->Colegiatura,
            'ApellidoPaterno' => $this->Empleado->ApellidoPaterno,
            'ApellidoMaterno' => $this->Empleado->ApellidoMaterno,
            'Nombres' => $this->Empleado->Nombres,
            'Especialidades' => $this->Especialidades,
            'Servicios' => $this->Servicios,
        ];
    }
}

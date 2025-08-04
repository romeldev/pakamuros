<?php

namespace Modules\Repo\Http\Resources;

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
            'IdColegioHIS' => (int)$this->idColegioHIS,
            'Colegiatura' => $this->Colegiatura,
            'IdEmpleado' => $this->Empleado->IdEmpleado,
            'ApeNom' => $this->Empleado->ApellidosNombres,
            'ApellidoPaterno' => $this->Empleado->ApellidoPaterno,
            'ApellidoMaterno' => $this->Empleado->ApellidoMaterno,
            'Nombres' => $this->Empleado->Nombres,
            'Servicios' => $this->Servicios->pluck('IdServicio'),
            'Especialidades' => $this->Especialidades->pluck('IdEspecialidad'),
            'esActivo' => $this->Empleado->esActivo ?? null, 
        ];
    }
}

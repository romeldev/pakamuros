<?php

namespace Modules\Repo\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RepoEspecialidadResource extends JsonResource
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
            'IdEspecialidad' => $this->IdEspecialidad,
            'Nombre' => $this->Nombre,
            'MedicoNoMedico' => $this->MedicoNoMedico,
            'IdDepartamento' => $this->IdDepartamento,//add
            'IdTipoServicio' => $this->IdTipoServicio2,//add
        ];
    }
}

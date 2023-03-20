<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterEspecialidadProgramadResource extends JsonResource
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
            'IdDepartamento' => $this->IdDepartamento,
            'Interconsultas' => $this->interconsultas->count(),
        ];
    }
}

<?php

namespace Modules\Common\Http\Resources\Search;

use Illuminate\Http\Resources\Json\JsonResource;

class PacienteResource extends JsonResource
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
            'IdPaciente' => $this->IdPaciente,
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'ApellidosNombres' => $this->ApellidosNombres,
            'FechaNacimiento' => $this->FechaNacimiento,
            'IdTipoSexo' => $this->IdTipoSexo,
            'IdTipoEdad' => $this->IdTipoEdad,
            'Edad' => $this->Edad,
        ];
    }
}

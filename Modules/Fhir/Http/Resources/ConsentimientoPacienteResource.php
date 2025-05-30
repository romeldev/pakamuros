<?php

namespace Modules\Fhir\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsentimientoPacienteResource extends JsonResource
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
            'Apellidos' => $this->Apellidos,
            'Nombres' => $this->Nombres,
            'FechaNacimiento' => $this->FechaNacimiento,
            'IdTipoDocumento' => $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'IdTipoSexo' => $this->IdTipoSexo,
            'Imagen' => $this->Imagen,
        ];
    }
}

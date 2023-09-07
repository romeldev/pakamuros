<?php

namespace Modules\Emergencia\Http\Resources;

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
            'FechaNacimiento' => $this->FechaNacimiento,
            'NroDocumento' => $this->NroDocumento,
            'NroHistoriaClinica' => $this->NroHistoriaClinica,
            'ApellidosNombres' => $this->ApellidosNombres,
            'NroHistoriaClinica' => $this->NroHistoriaClinica,
            'IdTipoNumeracion' => $this->IdTipoNumeracion,
            'IdTipoSexo' => $this->IdTipoSexo,
            
            // RELACIONES
            'DescripcionTipoNumeracion' => $this->TipoNumeracion->Descripcion,
            'DocIdentidad' => $this->DocIdentidad->Descripcion,
            'Sexo' => $this->Sexo->Descripcion,
        ];
    }
}

<?php

namespace Modules\Common\Http\Resources\Search;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Emergencia\Http\Resources\PacienteVinculoResource;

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
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'IdTipoNumeracion' => $this->IdTipoNumeracion,
            'IdTipoSexo' => $this->IdTipoSexo,
            
            // RELACIONES
            'DescripcionTipoNumeracion' => $this->TipoNumeracion->Descripcion,
            'DocIdentidad' => $this->DocIdentidad->Descripcion,
            'TipoSexo' => $this->Sexo->Descripcion,

            'IdTipoEdad' => $this->IdTipoEdad,
            'Edad' => $this->Edad,

            'NumeroHistoria' => $this->NumeroHistoria,
            'NumeroArchivo' => $this->NumeroArchivo,
            'Imagen' => $this->Imagen,
            'Telefono' => $this->Telefono,
            'IdCondicionMaterna' => $this->IdCondicionMaterna,
            'Religion' => $this->Religion,
            'IdEstadoCivil' => $this->IdEstadoCivil,
            'IdGradoInstruccion' => $this->IdGradoInstruccion,
            'IdTipoOcupacion' => $this->IdTipoOcupacion,
            'TieneTelefono' => $this->TieneTelefono,
            'Telefono' => $this->Telefono,
            'Vinculos' => PacienteVinculoResource::collection($this->Vinculos),
        ];
    }
}

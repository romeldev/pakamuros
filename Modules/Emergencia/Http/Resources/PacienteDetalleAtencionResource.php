<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PacienteDetalleAtencionResource extends JsonResource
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
            'IdTipoSexo' => $this->IdTipoSexo,
            'Sexo' => $this->sexo->Descripcion,
            'Etnia' => trim($this->etnia->desetni),
            'Idioma' => trim($this->idioma->Lengua),
            'EstadoCivil' => $this->estadoCivil->Descripcion,
            'Ocupacion' => $this->ocupacion->descripcion,

            'Edad' => $this->Edad,
            'IdTipoEdad' => $this->IdTipoEdad,
            'EdadText' => $this->EdadText,
        ];
    }
}

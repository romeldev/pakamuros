<?php

namespace Modules\Repo\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RepoPacienteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // return [
        //     'IdPaciente' => $this->IdPaciente,
        //     'NroHistoria' => $this->NroHistoriaClinica,
        //     'ApellidoPaterno' => $this->ApellidoPaterno,
        //     'ApellidoPaterno' => $this->ApellidoMaterno,
        //     'PrimerNombre' => $this->PrimerNombre,
        //     'SegundoNombre' => $this->SegundoNombre,
        //     'TercerNombre' => $this->TercerNombre,
        //     'FechaNacimiento' => $this->FechaNacimiento,
        // ];
        return [
            $this->IdPaciente,
            $this->NroHistoriaClinica,
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->SegundoNombre,
            $this->TercerNombre,
            $this->FechaNacimiento,
        ];
    }
}

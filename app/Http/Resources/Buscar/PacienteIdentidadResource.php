<?php

namespace App\Http\Resources\Buscar;

use Illuminate\Http\Resources\Json\JsonResource;

class PacienteIdentidadResource extends JsonResource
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
            //'IdPaciente' => $this->IdPaciente,
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
         
            'PrimerNombre' => $this->PrimerNombre,
            'SegundoNombre' => $this->SegundoNombre,
            'TercerNombre' => $this->TercerNombre,

            'FechaNacimiento' => $this->FechaNacimiento ? dateFormat($this->FechaNacimiento,'Y-m-d') : null,
            'IdTipoSexo' => $this->IdTipoSexo,
            'IdTipoEdad' => $this->IdTipoEdad,
            'EdadText' => $this->EdadText,
            'Edad' => $this->Edad,
            'DireccionDomicilio' => $this->DireccionDomicilio,
            'IdDistritoDomicilio' => $this->IdDistritoDomicilio,
            'DistritoDomicilio' => $this->DistritoDomicilio->Nombre,
           
        ];
    }
}

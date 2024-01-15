<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BuscarPacienteResource extends JsonResource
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
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
         
            'PrimerNombre' => $this->PrimerNombre,
            'SegundoNombre' => $this->SegundoNombre,
            'TercerNombre' => $this->TercerNombre,

            'FechaNacimiento' => $this->FechaNacimiento,
            'IdTipoSexo' => $this->IdTipoSexo,
            'DireccionDomicilio' => $this->DireccionDomicilio,
            'IdDistritoNacimiento' => $this->IdDistritoNacimiento,
            'IdDistritoDomicilio' => $this->IdDistritoDomicilio,
            'IdPaisDomicilio' => $this->IdPaisDomicilio,
            'Imagen' => $this->Imagen,
            'Firma' => $this->Firma,

            'DistritoNacimiento' => $this->DistritoNacimiento->Nombre,
            'DistritoDomicilio' => $this->DistritoDomicilio->Nombre,
            'PaisDomicilio' => $this->PaisDomicilio->Nombre,

            'Imagen' => $this->Imagen,
            'Firma' => $this->Firma,
        ];
    }
}

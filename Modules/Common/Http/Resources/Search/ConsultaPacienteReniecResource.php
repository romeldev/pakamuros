<?php

namespace Modules\Common\Http\Resources\Search;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsultaPacienteReniecResource extends JsonResource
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
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'PrimerNombre' => $this->PrimerNombre,
            'SegundoNombre' => $this->SegundoNombre,
            'TercerNombre' => $this->TercerNombre,
            'FechaNacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d') : null,
            'IdTipoSexo' => $this->IdTipoSexo,
            'DireccionDomicilio' => $this->DireccionDomicilio,
            'IdDistritoNacimiento' => $this->IdDistritoNacimiento,
            'IdDistritoDomicilio' => $this->IdDistritoDomicilio,
            'IdPaisDomicilio' => $this->IdPaisDomicilio,
            'Imagen' => $this->Imagen,
            'Firma' => $this->Firma,

            'PaisDomicilio' => $this->PaisDomicilio->Nombre,
            'DistritoDomicilio' => $this->DistritoDomicilio->Nombre,
            'DistritoNacimiento' => $this->DistritoNacimiento->Nombre,
            'TipoSexo' => $this->Sexo->Descripcion,
            'IdEstadoCivil' => $this->IdEstadoCivil,
        ];
    }

    
}

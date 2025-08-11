<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EmpleadoReniecResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdTipoDocumento'=> $this->IdTipoDocumento,
            'NroDocumento'=> $this->NroDocumento,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
            'IdTipoSexo' => $this->IdTipoSexo,
            'FechaNacimiento' => $this->FechaNacimiento ? dateFormat($this->FechaNacimiento,'Y-m-d') : null,
            'Imagen' => $this->Imagen,
            'IdPaisNacimiento' => $this->IdPaisNacimiento,
            'DireccionDomicilio' => $this->DireccionDomicilio,

        ];
    }
}

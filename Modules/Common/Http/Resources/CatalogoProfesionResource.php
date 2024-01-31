<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoProfesionResource extends JsonResource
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
            'IdProfesion' => $this->IdProfesion,
            'IdColegio' => $this->IdColegio,
            'Descripcion' => $this->Descripcion,
            'CodigoSis' => $this->CodigoSis,
            'CodigoRefcon' => $this->CodigoRefcon,
            'EsMedica' => $this->EsMedica,
        
            'Colegio' => $this->Colegio->Descripcion,
        ];
    }
}

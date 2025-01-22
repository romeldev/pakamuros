<?php

namespace Modules\Common\Http\Resources\Search;

use Illuminate\Http\Resources\Json\JsonResource;

class DistritoResource extends JsonResource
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
            'IdDistrito' => $this->IdDistrito,
            'Nombre' => $this->Nombre,
            'IdReniec' => $this->IdReniec,

            'IdProvincia' => $this->Provincia->IdProvincia,
            'Provincia' => $this->Provincia->Nombre,

            'IdDepartamento' => $this->Provincia->Departamento->IdDepartamento,
            'Departamento' => $this->Provincia->Departamento->Nombre,

            'CodigoReniec' => $this->CodigoReniec,
        ];
    }
}

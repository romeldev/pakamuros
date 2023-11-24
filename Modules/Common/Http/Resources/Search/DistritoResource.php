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
            'IdProvincia' => $this->IdProvincia,
            'Provincia' => $this->Provincia->Nombre,
            'IdDepartamento' => $this->Provincia->IdDepartamento,
            'Departamento' => $this->Provincia->Departamento->Nombre,
        ];
    }
}

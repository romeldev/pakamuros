<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class BuscarUbigeoResource extends JsonResource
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
            'NombreDistrito' => $this->Nombre,

            'IdProvincia' => $this->provincia->IdProvincia,
            'NombreProvincia' => $this->provincia->Nombre,

            'IdDepartamento' => $this->provincia->departamento->IdDepartamento,
            'NombreDepartamento' => $this->provincia->departamento->Nombre,

        ];
    }
}

<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class BuscarEstablecimientoResource extends JsonResource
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
            'IdEstablecimiento' => $this->IdEstablecimiento,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'Distrito' => $this->distrito->Nombre,
            'Provincia' => $this->distrito->provincia->Nombre,
            'Departamento' => $this->distrito->provincia->departamento->Nombre,
        ];
    }
}

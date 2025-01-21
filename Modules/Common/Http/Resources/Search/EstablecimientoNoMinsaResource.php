<?php

namespace Modules\Common\Http\Resources\Search;

use Illuminate\Http\Resources\Json\JsonResource;

class EstablecimientoNoMinsaResource extends JsonResource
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
            'Codigo' => $this->codigo,
            'Nombre' => $this->Nombre,
            'Distrito' => $this->Distrito->Nombre,
            'Provincia' => $this->Distrito->Provincia->Nombre,
            'Departamento' => $this->Distrito->Provincia->Departamento->Nombre,
            'CodigoSusalud' => $this->CodigoSusalud,
        ];
    }
}

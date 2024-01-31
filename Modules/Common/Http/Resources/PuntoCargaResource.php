<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PuntoCargaResource extends JsonResource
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
            'IdPuntoCarga'  => $this->IdPuntoCarga,
            'Descripcion'   => $this->Descripcion,
            'TipoPunto'     => $this->TipoPunto,
            'IdUPS'         => $this->IdUPS,
            'idServicio'    => $this->idServicio,
            'IdDepartamento'=> $this->servicioP->especialidades->IdDepartamento,
            'servicio'      => $this->servicioP,
            'ups'           => $this->ups,
            'GeneraOrdenMedica' => $this->GeneraOrdenMedica?? false,
        ];
    }
}

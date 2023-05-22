<?php

namespace Modules\Hospitalizacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CamaDisponibleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $srv = $this->servicioUbicacionActual;
        return [
            'IdCama' => $this->IdCama,
            'IdServicioUbicacionActual' => $this->IdServicioUbicacionActual,
            'text' => trim(implode('-', [
                "CAMA ".$this->Codigo,
                $srv->Nombre,
            ]))
        ];
    }
}

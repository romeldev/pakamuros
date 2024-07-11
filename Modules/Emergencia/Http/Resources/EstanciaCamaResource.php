<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EstanciaCamaResource extends JsonResource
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
            'IdCama' => $this->IdCama,
            'Codigo' => $this->Codigo,
            'IdServicioActual' => $this->IdServicioActual,
            'ServicioActual' => $this->ServicioActual->Nombre,
            'EspecialidadActual' => $this->ServicioActual->Especialidad->Nombre,
            'Estado' => $this->EstadoCama,
            'Tipo' => $this->TipoCama,
        ];
    }
}

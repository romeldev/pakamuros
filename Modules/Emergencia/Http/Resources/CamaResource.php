<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CamaResource extends JsonResource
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
            'Codigo' => trim($this->Codigo),
            'IdServicioPropietario' => $this->IdServicioPropietario,
            'IdServicioUbicacionActual' => $this->IdServicioUbicacionActual,

            // RELACIONES
            'ServicioPropietario' => $this->ServicioPropietario->Nombre,
            'ServicioUbicacionActual' => $this->ServicioUbicacionActual->Nombre,
            'EspecialidadServicioPropietario' => $this->ServicioPropietario->Especialidad->Nombre,
            'EspecialidadServicioActual' => $this->ServicioUbicacionActual->Especialidad->Nombre,
            'TipoCama' => $this->TipoCama->Descripcion,
            'EstadoCama' => $this->EstadoCama->Descripcion,
            'EstadoCamaColor' => $this->EstadoCama->Color,
        ];
    }
}

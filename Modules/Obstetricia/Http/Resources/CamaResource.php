<?php

namespace Modules\Enfermeria\Http\Resources;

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
            'Codigo' => $this->Codigo,
            'IdServicioPropietario' => $this->IdServicioPropietario,
            'IdServicioUbicacionActual' => $this->IdServicioUbicacionActual,
            'IdTiposCama' => $this->IdTiposCama,
            'IdCondicionOcupacion' => $this->IdCondicionOcupacion,
            'IdEstadoCama' => $this->IdEstadoCama,
            'IdPaciente' => $this->IdPaciente,

            // Relations
            // 'ServicioPropietario' => $this->ServicioPropietario->Nombre,
            // 'ServicioUbicacionActual' => $this->ServicioUbicacionActual->Nombre,
            // 'TipoCama' => $this->TipoCama->Descripcion,
            // 'CondicionOcupacion' => $this->CondicionOcupacion->Descripcion,
            // 'EstadoCama' => $this->EstadoCama->Descripcion,
            // 'EstadoCamaColor' => $this->EstadoCama->Color,
            'Paciente' => $this->Paciente->ApellidosNombres,
        ];
    }
}

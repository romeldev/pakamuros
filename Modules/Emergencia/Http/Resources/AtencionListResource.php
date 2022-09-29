<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionListResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'Paciente' => $this->paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->paciente->NroHistoriaClinica,
            'FechaNacimiento' => $this->paciente->FechaNacimiento,
            'FechaIngreso' => $this->FechaIngreso,
            'FechaEgreso' => $this->FechaEgreso,
            'ServicioActual' => $this->servicioIngreso->Nombre,
            'TipoNumeracion' => $this->paciente->tipoNumeracionHistoria->Descripcion,
            'Plan' => $this->fuenteFinanciamiento->Descripcion,
        ];
    }
}

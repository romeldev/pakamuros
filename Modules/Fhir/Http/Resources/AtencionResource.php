<?php

namespace Modules\Fhir\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionResource extends JsonResource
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
            'IdCuenta' => $this->IdCuenta,
            'IdCuenta' => $this->IdCuenta,
            'FechaHoraEgreso' => $this->FechaHoraEgreso,
            'ApellidosNombres' => $this->Paciente->ApellidosNombres,
            'NroHistoria' => $this->Paciente->NumeroHistoria,
            'Servicio' => $this->ServicioEgreso->Nombre,
            'FhirEntity' => $this->FhirEntity,
            'IdFhirEntity' => $this->FhirEntity->id,
            'SyncStatus' => $this->FhirEntity->sync_status,
        ];
    }
}

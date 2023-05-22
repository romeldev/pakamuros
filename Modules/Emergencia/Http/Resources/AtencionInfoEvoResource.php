<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionInfoEvoResource extends JsonResource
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
            'Evoluciones' => AtencionEvolucionResource::collection($this->Evoluciones->sortByDesc('IdEvolucion')),
            'Diagnosticos' => EvolucionDiagnosticoResource::collection($this->EvolucionDiagnosticos),
            'Dietas' => EvolucionDietaResource::collection($this->EvolucionDietas),
            'RecetasFarm' =>  RecetaFarmResource::collection($this->RecetasFarm),
            'RecetasServ' =>  RecetaServResource::collection($this->RecetasServ),
            'Prescripciones' => $this->EvolucionPrescripciones,
            'Interconsultas' => InterconsultaSolicitudResource::collection($this->Interconsultas),
        ];
    }
}

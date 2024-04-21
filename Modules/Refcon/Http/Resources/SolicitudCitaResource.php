<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudCitaResource extends JsonResource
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
            'IdSiaSis' => $this->IdSiaSis,
            'IdFinanciador' => $this->IdFinanciador,
            'IdTipoSeguro' => $this->IdTipoSeguro,
            'NroSeguro' => $this->NroSeguro,
            'FechaVenceSeguro' => $this->FechaVenceSeguro,
            'IdSolicitud' => $this->IdSolicitud,
            
            'ResumenAnamnesis' => $this->ResumenAnamnesis,
            'ResumenExamenFisico' => $this->ResumenExamenFisico,
            'Temperatura' => $this->Temperatura,
            'Peso' => $this->Peso,
            'Talla' => $this->Talla,
            'Presion' => $this->Presion,
            'FrecuenciaCardiaca' => $this->FrecuenciaCardiaca,
            'FrecuenciaRespiratoria' => $this->FrecuenciaRespiratoria,
        ];
    }
}

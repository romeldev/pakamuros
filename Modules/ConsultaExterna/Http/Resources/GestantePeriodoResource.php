<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ConsultaExterna\Models\GestanteControl;

class GestantePeriodoResource extends JsonResource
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
            'IdPeriodo' => $this->IdPeriodo,
            'FechaApertura' => $this->FechaApertura,
            'FechaCierre' => $this->FechaCierre,
            'IdAtencionApertura' => $this->IdAtencionApertura,
            'IdAtencionCierre' => $this->IdAtencionCierre,
            'IdPaciente' => $this->IdPaciente,
 
            // entrevista
            'Fur' => $this->Fur,
            'FechaEcografia' => $this->FechaEcografia,
            'CalculoEg' => $this->CalculoEg,
            'EgSem' => $this->EgSem,
            'EgDia' => $this->EgDia,
            'CalculoFpp' => $this->CalculoFpp,
            'Fpp' => $this->Fpp,
            'EsEmbarazoGemelar' => $this->EsEmbarazoGemelar,
            'EmbarazoGemelarCant' => $this->EmbarazoGemelarCant,
            'PesoPreGestacional' => $this->PesoPreGestacional,
            'NroPartos' => $this->NroPartos,
            'NroPartosPretermino' => $this->NroPartosPretermino,
            'NroAbortos' => $this->NroAbortos,
            'NroHijosVivos' => $this->NroHijosVivos,
        ];
    }
}

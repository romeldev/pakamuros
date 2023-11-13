<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GestanteEntrevistaResource extends JsonResource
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
            'IdEntrevista' => $this->IdEntrevista,
            'IdPeriodo' => $this->IdPeriodo,
            'TieneEcografia' => $this->TieneEcografia,
            'EcoCantSemanas' => $this->EcoCantSemanas,
            'EcoCantDias' => $this->EcoCantDias,
            'FechaEcografica' => $this->FechaEcografica,
            'FechaUltimRegla' => $this->FechaUltimRegla,
            'Fpp' => $this->Fpp,
            'FppTipoCalculo' => $this->FppTipoCalculo,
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

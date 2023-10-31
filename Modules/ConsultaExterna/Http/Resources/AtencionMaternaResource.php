<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionMaternaResource extends JsonResource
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
            'IdAtencionMaterna' => $this->IdAtencionMaterna,
            'IdAtencion' => $this->IdAtencion,
            'TieneEcografia' => $this->TieneEcografia,
            'EcoCantSemanas' => $this->EcoCantSemanas,
            'EcoCantDias' => $this->EcoCantDias,
            'FechaEcografica' => $this->FechaEcografica,
            'Fum' => $this->Fum,
            'Fpp' => $this->Fpp,
            'FppCalculo' => $this->FppCalculo,
            'EmbarazoGemelar' => $this->EmbarazoGemelar,
            'EmbarazoGemelarCant' => $this->EmbarazoGemelarCant,
            'PesoPreGestacional' => $this->PesoPreGestacional,
            'NroPartos' => $this->NroPartos,
            'NroPartosPretermino' => $this->NroPartosPretermino,
            'NroAbortos' => $this->NroAbortos,
            'NroHijosVivos' => $this->NroHijosVivos,
        ];
    }
}

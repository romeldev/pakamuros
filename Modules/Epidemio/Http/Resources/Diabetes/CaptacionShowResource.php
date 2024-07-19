<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;
use Illuminate\Http\Resources\Json\JsonResource;

class CaptacionShowResource extends JsonResource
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
            'IdCaptacion'       => $this->IdCaptacion,
            'FechaCaptacion'    => $this->FechaCaptacion,
            'IdTipoCaso'        => $this->IdTipoCaso,
            'TiempoEnfAnios'    => $this->TiempoEnfAnios,
            'TiempoEnfMeses'    => $this->TiempoEnfMeses,
            'IdTipoDiabetes'    => $this->IdTipoDiabetes,
            'OtroTipoDiabetes'  => $this->OtroTipoDiabetes,
            'Peso'              => $this->Peso,
            'Talla'             => $this->Talla,
            'IMC'               => $this->IMC,
            'PerimetroCintura'  => $this->PerimetroCintura,
            'Presion'           => $this->Presion,
            'NroConsultas'      => $this->NroConsultas,
            'NroHospi'          => $this->NroHospi,
        ];
    }
}

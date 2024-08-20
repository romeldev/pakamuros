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
            'FechaCaptacion'    => optional($this->FechaCaptacion)->format('Y-m-d'),
            'IdTipoCaso'        => $this->IdTipoCaso,
            'TiempoEnfAnios'    => $this->TiempoEnfAnios ?? 0,
            'TiempoEnfMeses'    => $this->TiempoEnfMeses ?? 0,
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

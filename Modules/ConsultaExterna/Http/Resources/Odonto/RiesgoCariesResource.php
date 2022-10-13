<?php

namespace Modules\ConsultaExterna\Http\Resources\Odonto;

use Illuminate\Http\Resources\Json\JsonResource;

class RiesgoCariesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        //dd($this->experienciaCaries);
        return [
            'id' => $this->id,
            'evaluacion_id' => $this->evaluacion_id,
            'cons_azucar_id' => $this->cons_azucar_id,
            'cons_azucar_text' => needle($this->consumoAzucar)->nombre,
            'estado_higiene_id' => $this->estado_higiene_id,
            'estado_higiene_text' => isset($this->estadoHigiene) ? $this->estadoHigiene->nombre . ' (' . $this->estadoHigiene->rango . ')'  : null,
            'exp_caries_id' => $this->exp_caries_id,
            'exp_caries_text' => needle($this->experienciaCaries)->nombre,
            'nivel_riesgo_id' => $this->nivel_riesgo_id,
            'nivel_riesgo_text' => needle($this->nivelRiesgo)->nombre,
            'indice_pb' => $this->indice_pb,
            'indice_pc' => $this->indice_pc,
            'iho_s' => $this->iho_s,
            'indice_hig_oral' => IndHigOralResource::collection($this->indiceHigieneOral),
        ];
    }
}

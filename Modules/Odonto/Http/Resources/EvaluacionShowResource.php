<?php

namespace Modules\Odonto\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Odonto\Http\Resources\IndHigOralResource;
use Modules\Odonto\Http\Resources\PreProcDienteResource;

class EvaluacionShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $dientesIni = $this->condicionesDientes->groupBy('diente_id')->map(function ($item) {
            return new PreProcDienteResource($item);
        });
        return [
            'id' => $this->id,
            'CuentaId' => $this->cuenta_id,
            'Cariados' => $this->cariados,
            'Obturados' => $this->obturados,
            'Perdidos' => $this->perdidos,
            'Extraer' => $this->extraer,
            'OclusionId' => $this->oclusion_id,
            'Observaciones' => $this->observaciones,
            'CPOD_CEOD' => $this->cpod_ceod,
            'ExpCariesId' => $this->exp_caries_id,
            'ConsAzucarId' => $this->cons_azucar_id,
            'EstadoHigieneId' => $this->estado_higiene_id,
            'NivelRiesgoId' => $this->nivel_riesgo_id,
            'IndicePB' => $this->indice_pb,
            'IndicePC' => $this->indice_pc,
            'ihoS' => $this->iho_s,
            'IndiceHigieneOralSimple' => IndHigOralResource::collection($this->indiceHigieneOral),
            'DientesIni' => $dientesIni->toArray(),
            'Fecha' => isset($this->created_at) ? $this->created_at->format('d-m-Y H:i') : null,
        ];
    }
}

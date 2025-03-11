<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\RecetaFarmResource;

class RecetaAtencionResource extends JsonResource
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
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'EmerHosp' => $this->EmerHosp,
            'Evoluciones' => $this->Evoluciones->sortByDesc('IdEvolucion')->values()->map(function($evo){
                return [
                    'IdEvolucion' => $evo->IdEvolucion,
                    'IdAtencion' => $evo->IdAtencion,
                    'SecuenciaEstancia' => $evo->SecuenciaEstancia,
                    'IdServicio' => $evo->IdServicio,
                    'IdMedico' => $evo->IdMedico,
                    'Fecha' => $evo->Fecha,
                    'RecetasFarm' =>  RecetaFarmResource::collection($evo->RecetasFarm),
                ];
            }),
        ];
    }
}

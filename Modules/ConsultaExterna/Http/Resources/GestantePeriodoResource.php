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

            'Entrevista' => new GestanteEntrevistaResource($this->Entrevista),
            'Controles' => GestanteControlResource::collection($this->Controles->sortByDesc('FechaHoraControl')),
        ];
    }
}

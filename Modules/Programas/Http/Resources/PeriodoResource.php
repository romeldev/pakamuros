<?php

namespace Modules\Programas\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PeriodoResource extends JsonResource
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
            'IdPrograma' => $this->IdPrograma,
            'FechaApertura' => $this->FechaApertura,
            'FechaCierre' => $this->FechaCierre,
            'IdAtencionApertura' => $this->IdAtencionApertura,
            'IdAtencionCierre' => $this->IdAtencionCierre,
            'IdPaciente' => $this->IdPaciente,

            'HistoriaMaterna' => new HistoriaMaternaResource($this->HistoriaMaterna),
        ];
    }
}

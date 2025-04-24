<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CentroQuirurgico\Http\Resources\ReporteDetalleLVCSResource;

class ReporteChequeoPreSopResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdReporte' => $this->IdReporte,
            'IdProgramacion' => $this->IdProgramacion,
            'Tipo' => $this->Tipo,
            'FechaRegistro' => $this->Contenido['FechaRegistro'],
            'DiagnosticosPreSop' => $this->Contenido['DiagnosticosPreSop'],
            'CirugiasPropuestas' => $this->Contenido['CirugiasPropuestas'],
            'Paciente' => $this->Contenido['Paciente'],
            'Items' => $this->Contenido['Items'],
            'DetallesLVCS' => ReporteDetalleLVCSResource::collection($this->whenLoaded('detalleLVCS')),

        ];
    }
}

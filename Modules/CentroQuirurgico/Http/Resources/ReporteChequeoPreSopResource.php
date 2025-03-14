<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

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
            'FechaRegistro' => $this->Contenido['FechaRegistro'],
            'DiagnosticosPreSop' => $this->Contenido['DiagnosticosPreSop'],
            'CirugiasPropuestas' => $this->Contenido['CirugiasPropuestas'],
            'Paciente' => $this->Contenido['Paciente'],
            'Items' => $this->Contenido['Items'],
            'Programacion' => new ProgramacionResource($this->whenLoaded('programacion')), // Opcional

        ];
    }
}

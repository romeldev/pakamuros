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
        $contenido = $this->Contenido ?? [];

        return [
            'IdReporte' => $this->IdReporte,
            'IdProgramacion' => $this->IdProgramacion,
            'Tipo' => $this->Tipo,
            'FechaRegistro' => $contenido['FechaRegistro'] ?? null,
            'DiagnosticosPreSop' => $contenido['DiagnosticosPreSop'] ?? [],
            'CirugiasPropuestas' => $contenido['CirugiasPropuestas'] ?? [],
            'Paciente' => $contenido['Paciente'] ?? [],
            'Items' => $contenido['Items'] ?? [],
            'DetallesLVCS' => ReporteDetalleLVCSResource::collection($this->whenLoaded('detalleLVCS')),

        ];
    }
}

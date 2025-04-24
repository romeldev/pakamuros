<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ReporteDetalleLVCSResource extends JsonResource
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
            'IdReporteDetalle' => $this->IdReporteDetalle,
            'IdReporte' => $this->IdReporte,
            'Items' => $this->Contenido['Items'],
            'Tipo' => $this->Tipo,
            'Estado' => $this->Estado
        ];
    }
}

<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InstrumentoDetalleResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdInstrumentoDetalle' => $this->IdInstrumentoDetalle,
            'IdProgramacion' => $this->Programacion->IdProgramacion ?? null,
             'IdInstrumento' => $this->Instrumentos->IdInstrumento ?? null,
            'Nombre' => $this->Instrumentos->Nombre?? null,
            'IdTipoInstrumento' => $this->Tipos->IdTipoInstrumento ?? null,
            'Cantidad' => $this->Cantidad,
            'Observaciones' => $this->Observaciones,
            'FechaCreacion' => $this->FechaCreacion,
            'IdInstrumentoEnfermeria'=> $this->IdInstrumentoEnfermeria,

        ];
    }
}

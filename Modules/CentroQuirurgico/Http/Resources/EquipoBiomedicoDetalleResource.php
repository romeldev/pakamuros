<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EquipoBiomedicoDetalleResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdEquipoBiomedicoDetalle' => $this->IdEquipoBiomedicoDetalle,
            'IdInstrumentoEnfermeria' => $this->IdInstrumentoEnfermeria,
            'Cantidad' => $this->Cantidad,
            'Observaciones' => $this->Observaciones,
            'Nombre'=> $this->Nombre,
            'TotalPiezas' => $this->TotalPiezas,
            'FechaCreacion' => $this->FechaCreacion,
        ];
    }
}

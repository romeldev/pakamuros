<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InstrumentoEnfermeriaResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdInstrumentoEnfermeria' => $this->IdInstrumentoEnfermeria,
            'IdProgramacion' => $this->IdProgramacion,
            'FechaRegistro'=> $this->FechaRegistro,
             'DetalleInstrumentos' =>SetMaterialesDetallesResource::collection($this->detalle),
             'DetalleEquipoRopa' =>SetEquipoRopaDetallesResource::collection($this->detalleSetRopa),
             'DetalleMedic' =>AdmiMecEnfermeriaResource::collection($this->detalleMedic),
             'DetalleBiomedico' =>EquipoBiomedicoDetalleResource::collection($this->detalleBiomedico),
             'Programacion' => new ProgramacionShowResource($this->Programacion),

           

        ];
    }
}

<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SetEquipoRopaResource extends JsonResource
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
            'IdSetEquipoRopa' => $this->IdSetEquipoRopa,
            'Nombre' => $this->Nombre,
            'TotalPiezas' => $this->TotalPiezas,
            'Descripcion' => $this->Detalles->first()->Procedencias->Descripcion, 
            'IdProcedencia' => $this->Detalles->first()->Procedencias->IdProcedencia, 
            'IdInstrumento' => $this->Detalles->first()->Procedencias->IdInstrumento, 

            'detalles' => SetDetalleEquipoRopaResource::collection($this->detalles),
          
          
        ];
    }
}

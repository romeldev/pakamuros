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
        $detalle = $this->Detalles->first();
        //dd($detalle);
        return [
            'IdSetEquipoRopa' => $this->IdSetEquipoRopa,
            'Nombre' => $this->Nombre,
            'TotalPiezas' => $this->TotalPiezas,
            'Descripcion' => optional(optional($detalle)->Procedencias)->Descripcion,
            'IdProcedencia' => optional(optional($detalle)->Procedencias)->IdProcedencia,
          //  'IdInstrumento' => optional(optional($detalle)->Procedencias)->IdInstrumento,
            // 'Descripcion' => optional(optional($detalle)->Procedencias)->Descripcion,
            // 'IdProcedencia' => optional(optional($detalle)->Procedencias)->IdProcedencia,
            // 'IdInstrumento' => optional(optional($detalle)->Procedencias)->IdInstrumento,

            

            'detalles' => SetDetalleEquipoRopaResource::collection($this->detalles),
          
          
        ];
    }
}

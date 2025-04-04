<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SetDetalleEquipoRopaResource extends JsonResource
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
            'IdSetDetalleEquipoRopa' => $this->IdSetDetalleEquipoRopa,
            'IdSetEquipoRopa' => $this->IdSetEquipoRopa,
            'IdProcedencia' => $this->IdProcedencia,
            'IdInstrumento' => $this->IdInstrumento,
         //U    'Nombre' => $this->Instrumentos->Nombre,
             'Nombre' => $this->Instrumentos->Nombre,
             'Descripcion' => $this->Procedencias->Descripcion,
             'Cantidad' => $this->Cantidad,
        ];
    }
}

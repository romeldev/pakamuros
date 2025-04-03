<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SetDetalleMaterialQuirurgicoResource extends JsonResource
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
            'IdSetDetalleMateriales' => $this->IdSetDetalleMateriales,
            'IdSetMateriales' => $this->IdSetMateriales,
            'IdInstrumento' => $this->IdInstrumento,
         //U    'Nombre' => $this->Instrumentos->Nombre,
             'Nombre' => $this->Instrumentos->Nombre,
            'Cantidad' => $this->Cantidad,

          
          
        ];
    }
}

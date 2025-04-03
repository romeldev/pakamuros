<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SetMaterialQuirurgicoResource extends JsonResource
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
            'IdSetMateriales' => $this->IdSetMateriales,
            'Nombre' => $this->Nombre,
            'TotalPiezas' => $this->TotalPiezas,
            

            'detalles' => SetDetalleMaterialQuirurgicoResource::collection($this->detalles),
          
          
        ];
    }
}

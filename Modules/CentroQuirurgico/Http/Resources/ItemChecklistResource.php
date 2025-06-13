<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemChecklistResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $this->loadMissing(['subitems', 'seccion']);

        return [
            'IdItem' => $this->IdItem,
            'Nombre' => $this->Nombre,
            'Estado' => $this->Estado,
            'IdSeccion' => $this->IdSeccion,
            'IdChecklist' => $this->IdChecklist,
            'NombreSeccion' => $this->seccion->Nombre ?? null,  
            'Subitems' => SubitemsChecklistResource::collection($this->subitems) ?? [],

        ];

        
    }

}

<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ChecklistResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $this->loadMissing(['item.subitems']);  

        return [
            'IdChecklist' => $this->IdChecklist,
            'Titulo' => $this->Titulo,
            'Tipo' => $this->Tipo,
            'Estado' => $this->Estado,
            'Items' => ItemChecklistResource::collection($this->item) ?? [],
        ];
    }
    

}

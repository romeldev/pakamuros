<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SubitemsChecklistResource extends JsonResource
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
            'IdSubitems' => $this->IdSubitems,
            'Nombre' => $this->Nombre,
            'Estado' => $this->Estado,
            'IdItem' => $this->IdItem,
            
        ];

        
    }

}

<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SeccionChecklistResource extends JsonResource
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
            'IdSeccion' => $this->IdSeccion,
            'Nombre' => $this->Nombre,
            'Estado' => $this->Estado,
            
        ];

        
    }

}

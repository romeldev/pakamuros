<?php

namespace Modules\Obstetricia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TurnoResource extends JsonResource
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
            'Id' => $this->Id,
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Descripcion,
            'Inicio' => $this->Inicio,
            'Fin' => $this->Fin,
            'Color' => $this->Color,
            
        ];

        
    }

}

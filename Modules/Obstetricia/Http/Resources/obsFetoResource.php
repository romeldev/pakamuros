<?php

namespace Modules\Obstetricia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class obsFetoResource extends JsonResource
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


            'IdObjetivo' => $this->IdObjetivo,
            'Descripcion' => $this->Descripcion,
            'Spp' => $this->Spp,
            'Fcf'=> $this->Fcf,
            'FechaCreacion' => $this->FechaCreacion,

        ];
    }
}

<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RegimenLaboralResource extends JsonResource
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
            'IdRegimenLaboral' => $this->IdRegimenLaboral,
            'Descripcion' => $this->Descripcion,
            'Estado' => $this->Estado,
            'Codigo' => $this->Codigo,

        ];
    }
}

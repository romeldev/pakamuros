<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EscalaCrudResource extends JsonResource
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
            'Menor' => $this->Menor,
            'Mayor' => $this->Mayor,
            'IdEdadMenor' => $this->IdEdadMenor,
            'IdEdadMayor' => $this->IdEdadMayor,
            'EdadMenor' => $this->Menor . ' ' . ($this->tipoEdadMenor->Descripcion ?? ''),
            'EdadMayor' => $this->Mayor . ' ' . ($this->tipoEdadMayor->Descripcion ?? ''),
        ];


    }

}

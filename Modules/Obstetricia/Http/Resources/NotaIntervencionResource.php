<?php

namespace Modules\Obstetricia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotaIntervencionResource extends JsonResource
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
            'IdNota' => $this->IdNota,
            'FechaRegistro' => $this->FechaRegistro,
            'Descripcion' => $this->Descripcion,

        ];
    }
}

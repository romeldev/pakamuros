<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TipoTurnoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdTurno'=> $this->IdTurno,
            'Codigo'=> $this->codTurno,
            'Turno'=> $this->Turno,
        ];
    }
}

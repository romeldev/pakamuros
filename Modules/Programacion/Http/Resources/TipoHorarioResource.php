<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TipoHorarioResource extends JsonResource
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
            'IdTipoHorario'=> $this->IdTipoHorario, 
            'Codigo'=> $this->Codigo, 
            'Horario'=> $this->Horario,             
        ];
    }
}

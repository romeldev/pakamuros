<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SubEscalaResource extends JsonResource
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
            'IdSubescala' => $this->IdSubescala,
            'IdEscala' => $this->IdEscala,
            'nombreEscala' => $this->escala->Descripcion,
            'Descripcion' => $this->Descripcion,
            'Comentario' => $this->Comentario,
            'Puntaje' => $this->Puntaje ?? null,

        ];


    }

}

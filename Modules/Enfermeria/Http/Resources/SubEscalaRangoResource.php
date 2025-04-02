<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SubEscalaRangoResource extends JsonResource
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
            'IdRango' => $this->IdRango,
            'IdSubescala' => $this->IdSubescala,
            'nameSubescala' => $this->subescala->Descripcion ?? null,
            'Descripcion' => $this->Descripcion,
            'Menor' => $this->Menor,
            'Mayor' => $this->Mayor,
            'Color' => $this->Color,

        ];


    }

}

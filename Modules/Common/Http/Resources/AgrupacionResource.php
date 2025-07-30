<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AgrupacionResource extends JsonResource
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
            'IdAgrupacion' => $this->IdAgrupacion,
            'Abreviatura' => $this->Abreviatura,
            'Nombre' => $this->Nombre,
        ];
    }
}

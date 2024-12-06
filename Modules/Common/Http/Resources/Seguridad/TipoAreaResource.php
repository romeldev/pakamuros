<?php

namespace Modules\Common\Http\Resources\Seguridad;

use Illuminate\Http\Resources\Json\JsonResource;

class TipoAreaResource extends JsonResource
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
            'IdTipoArea' => $this->IdTipoArea,
            'Descripcion' => $this->Descripcion,
            'Estado' => $this->Estado,
            'Nivel' => $this->Nivel,

        ];
    }
}

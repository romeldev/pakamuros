<?php

namespace Modules\Odonto\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OclusalResource extends JsonResource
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
            'id' => $this->id,
            'nombre' => $this->nombre,
            'clave' => $this->clave,
        ];
    }
}

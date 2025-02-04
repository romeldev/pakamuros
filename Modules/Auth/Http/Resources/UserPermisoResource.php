<?php

namespace Modules\Auth\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserPermisoResource extends JsonResource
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
            'IdPermiso' => $this->IdPermiso,
            'Descripcion' => $this->Descripcion,
            'Modulo' => $this->Modulo,
        ];
    }
}

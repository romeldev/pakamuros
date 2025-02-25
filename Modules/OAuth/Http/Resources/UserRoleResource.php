<?php

namespace Modules\OAuth\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserRoleResource extends JsonResource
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
            'id' => $this->IdRol,
            'name' => trim($this->Nombre),
            'state' => $this->Estado,
        ];
    }
}

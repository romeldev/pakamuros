<?php

namespace App\Http\Resources\Buscar;

use Illuminate\Http\Resources\Json\JsonResource;

class IEResource extends JsonResource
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
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Descripcion,
        ];
    }
}

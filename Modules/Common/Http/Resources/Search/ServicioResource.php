<?php

namespace Modules\Common\Http\Resources\Search;

use Illuminate\Http\Resources\Json\JsonResource;

class ServicioResource extends JsonResource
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
            'IdProducto' => $this->IdProducto ?? null,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
        ];
    }
}

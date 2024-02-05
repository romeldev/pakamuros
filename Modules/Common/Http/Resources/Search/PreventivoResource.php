<?php

namespace Modules\Common\Http\Resources\Search;

use Illuminate\Http\Resources\Json\JsonResource;

class PreventivoResource extends JsonResource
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
            'IdPreventivo' => $this->IdPreventivo,
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Descripcion,
        ];
    }
}

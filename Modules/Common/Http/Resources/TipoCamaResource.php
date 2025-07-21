<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TipoCamaResource extends JsonResource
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
            'IdTipoCama' => $this->IdTipoCama,
            'Descripcion' => $this->Descripcion,

        ];
    }
}


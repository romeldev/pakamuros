<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UpsSighResource extends JsonResource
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
            'IdUps' => $this->IdUps,
            'Denominacion' => $this->Denominacion,
            'CodigoSuSalud' => $this->CodigoSuSalud
        ];
    }
}

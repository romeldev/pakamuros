<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HisColegiosResource extends JsonResource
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
            'IdColegio' => $this->IdColegio,
            'Descripcion' => $this->Descripcion,
            'CodigoSis' => $this->CodigoSis,
            'CodigoRefcon' => $this->CodigoRefcon
        ];
    }
}

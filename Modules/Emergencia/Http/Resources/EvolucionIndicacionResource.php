<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EvolucionIndicacionResource extends JsonResource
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
            'IdIndicacion' => $this->IdIndicacion,
            'IdEvolucion' => $this->IdEvolucion,
            'Descripcion' => $this->Descripcion,
        ];
    }
}

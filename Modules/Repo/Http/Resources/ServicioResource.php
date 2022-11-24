<?php

namespace Modules\Repo\Http\Resources;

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
            'IdServicio' => $this->IdServicio,
            'Nombre' => $this->Nombre,
            'EsObservacionEmergencia' => $this->EsObservacionEmergencia,
        ];
    }
}

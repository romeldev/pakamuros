<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UpsSaludResource extends JsonResource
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
            'IdServicioCatalogo' => $this->IdServicioCatalogo,
            'Denominacion' => $this->Denominacion,
            'CodigoSuSalud' => $this->CodigoSuSalud,
            'Servicio' => $this->Servicio,
        ];
    }
}

<?php

namespace Modules\Laboratorio\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamPerServResources extends JsonResource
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
            'tipo_servicio' => $this->tipo_servicio,
            'servicio' => $this->servicio,
            'examen' => $this->examen,
            'cant' => $this->cant,
        ];
        return parent::toArray($request);
    }
}

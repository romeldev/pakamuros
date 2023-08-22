<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamenFisicoResource extends JsonResource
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
            'General' => null,
            'Cardiovascular' => null,
            'Neurologico' => null,
            'Locomotor' => null,
            'Respiratorio' => null,
            'Abdomen' => null,
            'Genitourinario' => null,
            'Otros' => null,
        ];
    }
}

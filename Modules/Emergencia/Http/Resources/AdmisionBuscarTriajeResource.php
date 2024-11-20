<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AdmisionBuscarTriajeResource extends JsonResource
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
            'IdTriaje' => $this->IdTriaje,
        ];
    }
}

<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EstadoComprobanteResource extends JsonResource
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
            'IdEstadoComprobante' => $this->IdEstadoComprobante,
            'Descripcion' => $this->Descripcion,

        ];
    }
}

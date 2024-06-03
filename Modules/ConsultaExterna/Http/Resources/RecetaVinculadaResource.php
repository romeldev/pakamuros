<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaVinculadaResource extends JsonResource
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
            'Producto' => $this->Producto->Nombre,
            'Diagnostico' => $this->Diagnostico->CodigoCIE10,
        ];
    }
}

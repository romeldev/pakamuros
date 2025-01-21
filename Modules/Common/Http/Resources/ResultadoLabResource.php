<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ResultadoLabResource extends JsonResource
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
            'CodigoCPMS'        => $this->CodigoInterno,
            'Resultado'         => $this->Resultado,
            'FechaCreacion'     => $this->FechaCreacion->format('Y-m-d H:i'),
        ];
    }
}

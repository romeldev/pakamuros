<?php

namespace Modules\ConsultaExterna\Http\Resources\Odonto;

use Illuminate\Http\Resources\Json\JsonResource;

class IndHigOralResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'plantilla_id' => $this->plantilla_id,
            'plantilla_nro' => $this->plantilla->plantilla_nro,
            'pieza' => $this->plantilla->pieza,
            'tipo_pieza' => $this->plantilla->tipo_pieza,
            'resultado' => $this->resultado,
        ];
    }
}

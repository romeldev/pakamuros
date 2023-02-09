<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AlergiaResource extends JsonResource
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
            'IdAlergia' => $this->IdAlergia,
            'Descripcion' => $this->Descripcion,
            'Respuesta' => $this->Respuesta,
            'IdPaciente' => $this->IdPaciente,
        ];
    }
}

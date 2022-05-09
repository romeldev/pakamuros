<?php

namespace Modules\BancoSangre\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BSViajeResource extends JsonResource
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
            "id" => $this->id,
            "lugar" => $this->lugar,
            "valorPermanencia" => $this->valorPermanencia,
            "permanencia_id" => $this->permanencia_id,
            "permanencia" => $this->permanencia->nombre,
            "fechaViaje" => $this->fechaViaje,
            "postulante_id" => $this->postulante_id
        ];
        return parent::toArray($request);
    }
}

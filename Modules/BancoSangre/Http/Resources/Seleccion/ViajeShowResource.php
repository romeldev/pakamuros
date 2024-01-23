<?php

namespace Modules\BancoSangre\Http\Resources\Seleccion;

use Illuminate\Http\Resources\Json\JsonResource;

class ViajeShowResource extends JsonResource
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
            "Lugar" => $this->lugar,
            "ValorPermanencia" => $this->valorPermanencia,
            "PermanenciaId" => $this->permanencia_id,
            "Permanencia" => $this->permanencia->nombre,
            "FechaViaje" => $this->fechaViaje,
            "PostulanteId" => $this->postulante_id
        ];
    }
}

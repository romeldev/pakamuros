<?php

namespace Modules\BancoSangre\Http\Resources;

use App\Http\Resources\PacienteResource;
use Illuminate\Http\Resources\Json\JsonResource;

class BSPostulanteResource extends JsonResource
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
            'idPacienteGalanhos' => $this->idPacienteGalanhos,
            'paciente' => new PacienteResource($this->paciente),
            'viajes' => BSViajeResource::collection($this->viajes),
            'donaciones' => $this->donaciones,
            'solicitudes' => $this->solicitudes,
            'lugarTrabajo' => $this->lugarTrabajo,
        ];
        return parent::toArray($request);
    }
}

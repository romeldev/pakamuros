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
        $temp = parent::toArray($request);
        $temp['viajes'] = BSViajeResource::collection($this->viajes);
        $temp['donaciones'] = $this->donaciones;
        $temp['solicitudes'] = $this->solicitudes;
        $temp['lugarTrabajo'] = $this->lugarTrabajo;
        $temp['IdTipoSexo'] = $this->IdTipoSexo;
        $temp['postulanteText'] = $this->FullName;
        $temp['TipoDocIdentidadText'] = optional($this->TipoDocIdentidad)->Descripcion;
        return $temp;
    }
}

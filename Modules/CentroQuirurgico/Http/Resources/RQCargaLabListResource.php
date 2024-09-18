<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RQCargaLabListResource extends JsonResource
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
            'IdExamenPlantilla' => $this->IdExamenPlantilla,
            'ExamenPlantilla' => $this->examenPlantilla->Descripcion,
            'CodigoInternoPrueba' => $this->CodigoInternoPrueba,
            'PruebaPlantilla' => $this->pruebaPlantilla->Descripcion,
            'FechaCreacion' => $this->created_at->format('d-m-Y H:i:s'),
        ];
    }
}

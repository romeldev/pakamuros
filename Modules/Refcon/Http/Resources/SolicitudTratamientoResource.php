<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudTratamientoResource extends JsonResource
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
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Medicamento->Nombre,
            'Cantidad' => $this->Cantidad,
            'Frecuencia' => $this->Frecuencia,
            'Periodo' => $this->Periodo,
            'IdUnidadTiempo' => $this->IdUnidadTiempo,
            'CodigoDx' => $this->CodigoDx,
        ];
    }
}

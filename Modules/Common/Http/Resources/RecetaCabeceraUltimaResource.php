<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
class RecetaCabeceraUltimaResource extends JsonResource
{
    /**
     * Transforma el recurso en un array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'idRecetaGeneral' => $this->idRecetaGeneral,
            'idAtencion' => $this->idAtencion,
            'FechaRegistro' => $this->FechaRegistro,
        
            'detalles' => RecetaDetalleUltimaResource::collection($this->whenLoaded('detalles'))
        ];
    }
}

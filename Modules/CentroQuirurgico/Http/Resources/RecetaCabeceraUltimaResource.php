<?php

namespace Modules\CentroQuirurgico\Http\Resources;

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
            'id' => $this->id,
            'IdReceta' => $this->IdReceta,
            'IdRecetaGeneral' => $this->IdRecetaGeneral,
            'FechaRegistro' => $this->FechaRegistro,
            'DetalleCabMed' =>RecetaDetalleUltimaResource::collection($this->detalles),
            
        
        ];
    }
}

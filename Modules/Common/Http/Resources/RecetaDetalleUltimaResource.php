<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\DetalleDosisResource;

class RecetaDetalleUltimaResource extends JsonResource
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
            'IdReceta' => $this->IdReceta ?? null,
            'DosisUnitaria' => $this->DosisUnitaria,
            'IdVia'  => $this->IdVia,
            'IdItem'  => $this->IdItem,
            'FechaRegistro' => $this->FechaRegistro,
            'Estado'  => $this->Estado,
            'NombreMed' =>$this->Item->Nombre ?? null,
            'Via' =>$this->Via->Descripcion ?? null,
            'IdRecetaCabeceraUltima' => $this->IdRecetaCabeceraUltima,
            
            'DetalleDosis' =>DetalleDosisResource::collection($this->detallesDosis),


        

  
           
        ];
    }
}

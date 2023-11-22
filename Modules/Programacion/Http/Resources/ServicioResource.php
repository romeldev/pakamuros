<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServicioResource extends JsonResource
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
            'IdServicio'=> $this->IdServicio,
            'Denominacion'=> $this->Denominacion,
            'IdTipoServicio'=> $this->IdTipoServicio,
            'IdServicioPlantilla'=> $this->IdServicioPlantilla,
            'IdUps'=>  $this->IdUps,
            //relaciones
            'NombreTipoServicio'=> $this->TipoServicio->Descripcion,   
            'NombreServicio'=> $this->ServicioPlantilla->Denominacion,
            'NombreUps'=> $this->Ups->UpsPlantilla->Denominacion,

        ];
    }
}

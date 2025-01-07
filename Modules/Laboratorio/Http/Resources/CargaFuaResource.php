<?php

namespace Modules\Laboratorio\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CargaFuaResource extends JsonResource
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
            'IdCargaFua'=>$this->IdCargaFua,
            'IdExamenPlantilla'=>$this->IdExamenPlantilla,
            'IdPrueba'=>$this->IdPrueba,
            'OrdenFua'=>$this->OrdenFua,
            'Estado'=>$this->Estado,
            'MuestraResultado'=>$this->MuestraResultado,
            'ExamenPlantilla'=>$this->ExamenPlantilla,
            'PruebaPlantilla'=>$this->PruebaPlantilla,
       ];
    }
}

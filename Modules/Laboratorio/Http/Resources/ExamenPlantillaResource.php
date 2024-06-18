<?php

namespace Modules\Laboratorio\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamenPlantillaResource extends JsonResource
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
            'IdExamenPlantilla'=>$this->IdExamenPlantilla,
            'Descripcion'=>$this->Descripcion,
            'codigo'=>$this->codigo,
            'Estado'=>$this->Estado,
            'confidencial'=>$this->confidencial,
            'IdAreaLaboratorio'=>$this->IdAreaLaboratorio,
            'ExamenPlantilla_id'=>$this->ExamenPlantilla_id,
            'child'=>$this->child,
            'prioridad'=>$this->prioridad,
            'automatico'=>$this->automatico,
            'custom_view'=>$this->custom_view,
       ];
    }
}

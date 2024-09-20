<?php

namespace Modules\Laboratorio\Http\Resources\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamenPlantillaShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // dd($this);
        return [
            "IdExamenPlantilla" => $this->IdExamenPlantilla,
            "Descripcion" => $this->Descripcion,
            "Codigo" => $this->codigo,
            "Estado" => $this->Estado,
            "Activo" => $this->Estado == 'Activo',
            "Confidencial" => $this->confidencial,
            "IdAreaLaboratorio" => $this->IdAreaLaboratorio,
            "Area" => $this->Area->Nombre,
            "ParentId" => $this->Parents->pluck('IdExamenPlantilla'),
            "TienePlantilla" => $this->ExamenPlantilla_id > 0,
            'Child' => $this->child,
            'Prioridad' => $this->prioridad,
            'Automatico' => $this->automatico,
            'CustomView' => $this->custom_view,
            'Pruebas' => PruebaPlantillaListResource::collection($this->PruebasPlantilla)
        ];
        return parent::toArray($request);
    }
}

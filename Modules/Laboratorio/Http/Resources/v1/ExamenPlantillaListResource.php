<?php

namespace Modules\Laboratorio\Http\Resources\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamenPlantillaListResource extends JsonResource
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
            "ParentsId" => $this->parents->map(function ($item) {
                return $item->IdExamenPlantilla;
            }),
            "EsPlantilla" => !$this->child,
            'Child' => $this->child,
            'Prioridad' => $this->prioridad,
            'Automatico' => $this->automatico,
            'CustomView' => $this->custom_view,
            'NroPruebas' => $this->child ? $this->pruebas_plantilla_count : null,
        ];
        return parent::toArray($request);
    }
}

<?php

namespace App\Http\Resources\LabResources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamToAudiFromCacheResource extends JsonResource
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
            'IdExamen' => $this->IdExamen,
            'FechaCreacion' => $this->fecha_creacion_text,
            'IdOrdenLaboratorio' => $this->IdOrdenLaboratorio,
            'IdAreaLaboratorio' => $this->IdAreaLaboratorio,
            'Descripcion' => $this->Descripcion,
            'Comentarios' => $this->Comentarios,
            'FechaValidacion' => $this->FechaValidacion,
            'HoraValidadcion' => $this->HoraValidadcion,
            'FechaTomaPrueba' => $this->FechaTomaPrueba,
            'HoraTomaPrueba' => $this->HoraTomaPrueba,
            'TipoMuestra' => $this->TipoMuestra,
            'examen_id' => $this->examen_id,
            'child' => $this->child,
            'prioridad' => $this->prioridad,
            'custom_view' => $this->custom_view,
            'clave_e' => $this->clave_e,
            'empleado_id' => $this->empleado_id
        ];
        return parent::toArray($request);
    }
}

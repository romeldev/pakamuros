<?php

namespace App\Http\Resources\LabResources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamResource extends JsonResource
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
            "IdExamen"    => $this->IdExamen,
            "IdOrdenLaboratorio"    => $this->IdOrdenLaboratorio,
            "Descripcion"    => $this->Descripcion,
            "Comentarios"    => $this->Comentarios,
            "FechaCreacion"    => $this->FechaCreacion,
            "IdAreaLaboratorio"    => $this->IdAreaLaboratorio,
            "IdEmpleadoValido"    => $this->IdEmpleadoValido,
            "FechaValidacion"    => $this->FechaValidacion,
            "HoraValidacion"    => dateFormat($this->HoraValidacion, 'H:i:s'),
            "FechaTomaPrueba"    => $this->FechaTomaPrueba,
            "HoraTomaPrueba"    => dateFormat($this->HoraTomaPrueba, 'H:i:s'),
            "TipoMuestra"    => $this->TipoMuestra,
            "examen_id"    => $this->examen_id,
            "child"    => $this->child,
            "prioridad"    => $this->prioridad,
            "custom_view"    => $this->custom_view,
            "clave_e"    => $this->clave_e,
            "IdEmpleadoVerifico"    => $this->IdEmpleadoVerifico,
            "FechaVerificacion"    => $this->FechaVerificacion,
            "empleado_id"    => $this->empleado_id,
            "pruebas_count"    => $this->pruebas_count,
            "fecha_creacion_text"    => $this->fecha_creacion_text,
            "empleado_abrev"    => $this->empleado_abrev,
            "subexamenes"    => ExamResource::collection($this->subexamenes),
            "empleado_valido"    => $this->empleadoValido,
            "empleado_verifico"    => $this->empleado_verifico,
            "pruebas"    =>  PruebaResource::collection($this->pruebas),
            "area_laboratorio"    => $this->area_laboratorio,
            "automatico"    => $this->plantilla->automatico,
            "empleado"   => $this->empleado,
        ];
        return parent::toArray($request);
    }
}

<?php

namespace Modules\Laboratorio\Http\Resources\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamenResource extends JsonResource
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
            "IdExamen"              => $this->IdExamen,
            "ClaveE"                => $this->clave_e,
            "IdOrden"               => $this->IdOrdenLaboratorio,
            "Descripcion"           => $this->Descripcion.' (N°'.$this->NroExamen.')',
            // "DescripcionText"       => $this->Descripcion.'(N°'.$this->NroExamen.')',
            "Comentarios"           => $this->Comentarios,
            "FechaCreacion"         => $this->FechaCreacion,
            "IdArea"                => $this->IdAreaLaboratorio,
            "IdEmpleadoValido"      => $this->IdEmpleadoValido,
            "FechaValidacion"       => $this->FechaValidacion,
            "HoraValidacion"        => dateFormat($this->HoraValidacion, 'H:i:s'),
            "FechaTomaPrueba"       => $this->FechaTomaPrueba,
            "HoraTomaPrueba"        => dateFormat($this->HoraTomaPrueba, 'H:i:s'),
            "TipoMuestra"           => $this->TipoMuestra,
            "ExamenId"              => $this->examen_id,
            "Child"                 => $this->child,
            "Prioridad"             => $this->prioridad,
            "FechaVerificacion"     => $this->FechaVerificacion,
            "pruebas_count"         => $this->pruebas_count,
            "FechaCreacion"         => $this->FechaCreacion->format('Y-m-d H:i'),
            "Registro"              => [
                'IdEmpleado'        => $this->Registro->IdEmpleado,
                'Abreviatura'       => $this->Registro->Abreviatura,
                'ApellidosNombres'  => $this->Registro->ApellidosNombres ?? null,
            ],
            "Verifico"              => [
                'IdEmpleado'        => $this->Verifico->IdEmpleado,
                'Abreviatura'       => $this->Verifico->Abreviatura,
                'ApellidosNombres'  => $this->Verifico->ApellidosNombres ?? null,
            ],
            "Valido"                => [
                'IdEmpleado'        => $this->Valido->IdEmpleado,
                'Abreviatura'       => $this->Valido->Abreviatura,
                'ApellidosNombres'  => $this->Valido->ApellidosNombres ?? null,
            ],
            "Childs"                => ExamenResource::collection($this->Childs),
            "Pruebas"               =>  PruebaResource::collection($this->Pruebas),
            "Automatico"            => $this->Plantilla->automatico,
        ];
        return parent::toArray($request);
    }
}

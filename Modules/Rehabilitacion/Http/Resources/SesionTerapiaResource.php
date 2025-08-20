<?php

namespace Modules\Rehabilitacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SesionTerapiaResource extends JsonResource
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
            'IdSesion' => $this->IdSesion,
            'IdOrdenTerapia' => $this->IdOrdenTerapia,
            'IdCuenta' => $this->IdAtencion,
            'IdEmpleado' => $this->IdEmpleado,
            'Fecha' => $this->Fecha,
            'Estado' => $this->Estado,
            'Comentario' => $this->Comentario,
            'Empleado' => $this->Empleado->ApellidosNombres,

            'IdEmpleadoSV' => $this->IdEmpleadoSV,
            'EmpleadoSV' => $this->EmpleadoSV->ApellidosNombres,
            'SignosVitales' => $this->SignosVitales,
            'EstadoItem' => $this->EstadoItem,
            'MotivoAusencia' => $this->MotivoAusencia,
            'FechaEjecucion' => $this->FechaEjecucion,
        ];
    }
}

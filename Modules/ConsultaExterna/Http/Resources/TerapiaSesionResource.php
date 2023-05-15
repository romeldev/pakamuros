<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TerapiaSesionResource extends JsonResource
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
            'IdOrden' => $this->IdOrden,
            'IdEmpleado' => $this->IdEmpleado,
            'Fecha' => $this->Fecha,
            'Estado' => $this->Estado,
            'Comentario' => $this->Comentario,
            'Empleado' => $this->Empleado->ApellidosNombres,

            'IdEmpleadoSV' => $this->IdEmpleadoSV,
            'EmpleadoSV' => $this->EmpleadoSV->ApellidosNombres,
            'SignosVitales' => $this->SignosVitalesFormat,
        ];
    }
}

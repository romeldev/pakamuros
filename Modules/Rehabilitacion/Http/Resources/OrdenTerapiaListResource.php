<?php

namespace Modules\Rehabilitacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrdenTerapiaListResource extends JsonResource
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
            'IdOrdenTerapia' => $this->IdOrdenTerapia,
            'Estado' => $this->Estado,
            'IdAtencion' => $this->IdAtencion,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            'Indicaciones' => $this->Indicaciones,
            'IdTerapia' => $this->IdTerapia,
            'Cantidad' => $this->Cantidad,
            'Frecuencia' => $this->Frecuencia,

            'Terapia' => $this->Terapia->Descripcion,
            'EstadoText' => $this->EstadoText,

            'Medico' => $this->Medico->Empleado->ApellidosNombres,
            'Sesiones' => $this->Sesiones->count(),
            'Paciente' => $this->Atencion->Paciente->ApellidosNombres,
            'IdCuenta' => $this->Atencion->IdCuenta,
            'Progreso' => $this->Sesiones->count().'/'.$this->Cantidad,
        ];
    }
}

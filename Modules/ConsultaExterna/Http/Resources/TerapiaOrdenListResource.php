<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TerapiaOrdenListResource extends JsonResource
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
            'IdOrden' => $this->IdOrden,
            'Estado' => $this->Estado,
            'IdAtencion' => $this->IdAtencion,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            'Indicaciones' => $this->Indicaciones,
            'IdTipoTerapia' => $this->Terapia->IdTipoTerapia,
            'IdTerapia' => $this->IdTerapia,
            'Cantidad' => $this->Cantidad,
            'Frecuencia' => $this->Frecuencia,

            'Terapia' => $this->Terapia->Descripcion,
            'TipoTerapia' => $this->Terapia->TipoTerapia->Descripcion,
            'EstadoText' => $this->EstadoText,

            'Medico' => $this->Medico->Empleado->ApellidosNombres,
            'Servicio' => $this->Servicio->Nombre,
            'Sesiones' => $this->Sesiones->count(),
            'Paciente' => $this->Atencion->Paciente->ApellidosNombres,
            'IdCuenta' => $this->Atencion->IdCuenta,

            'Progreso' => $this->Sesiones->count().'/'.$this->Cantidad,
        ];
    }
}

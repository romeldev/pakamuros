<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TerapiaPlanResource extends JsonResource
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
            'IdPlan' => $this->IdPlan,
            'IdAtencion' => $this->IdAtencion,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            'Estado' => $this->Estado,
            'Indicaciones' => $this->Indicaciones,

            'Servicio' => $this->Servicio->Nombre,
            'Medico' => $this->Medico->Empleado->ApellidosNombres,


            'Terapias' => $this->Terapias->map(function($terapia) {
                return [
                    'IdOrden' => (int) $terapia->pivot->IdOrden,
                    'IdTerapia' => $terapia->IdTerapia,
                    'IdTipoTerapia' => $terapia->IdTipoTerapia,
                    'Terapia' => $terapia->Descripcion,
                    'Codigo' => $terapia->Codigo,
                    'TipoTerapia' => $terapia->TipoTerapia->Descripcion,
                    'Cantidad' => $terapia->pivot->Cantidad,
                ];
            })
        ];
    }
}

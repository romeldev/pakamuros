<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TerapiaOrdenResource extends JsonResource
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
            'IdTerapia' => $this->IdTerapia,
            'Cantidad' => $this->Cantidad,
            'Estado' => $this->Estado,
            'FechaRegistro' => $this->TerapiaPlan->Fecha,

            'CodigoTerapia' => $this->Terapia->Codigo,
            'Terapia' => $this->Terapia->Descripcion,
            'TipoTerapia' => $this->Terapia->TipoTerapia->Descripcion,

            'NroCuenta' => $this->Atencion->IdCuenta,
            'Paciente' => $this->Atencion->Paciente->ApellidosNombres,
            'Cantidad' => $this->Cantidad,
            'NroSesiones' => $this->Sesiones->count(),
        ];
    }
}

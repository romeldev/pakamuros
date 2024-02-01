<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AdmisionHistorialResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'Servicio' => $this->ServicioIngreso->Nombre,
            'Fecha' => $this->FechaHoraIngreso,
            'Estado' => $this->Estado,
            'Atendido' => $this->FechaEgreso?? false,
        ];
    }
}

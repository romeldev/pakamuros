<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BuscarAtencionResource extends JsonResource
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
            'FechaAtencion' => $this->FechaHoraIngreso,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdFua' => $this->Fua->IdFua,

            //relaciones
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'ApellidosNombres' => $this->Paciente->ApellidosNombres,
        ];
    }
}

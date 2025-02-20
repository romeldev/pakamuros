<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BuscarAtencionResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'FechaAtencion' => $this->FechaHoraIngreso,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdHis' => $this->HisAtencion->Id,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'ApellidosNombres' => $this->Paciente->ApellidosNombres,
        ];
    }
}

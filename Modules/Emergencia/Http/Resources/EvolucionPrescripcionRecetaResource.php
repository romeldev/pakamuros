<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EvolucionPrescripcionRecetaResource extends JsonResource
{

    public function toArray($request)
    {

        return [
            'IdEvolucion' => $this->IdEvolucion,
            'IdAtencion' => $this->IdAtencion,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,
            'IdServicio' => $this->IdServicio,
            'Servicio'  => $this->Servicio->Nombre,
            'IdMedico' => $this->IdMedico,
            'Prescripcion' => $this->Prescripcion,
            'Fecha' => $this->Fecha,
        ];
    }
}

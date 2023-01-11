<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VisitaMedicaResource extends JsonResource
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
            'IdVisitaMedica' => $this->IdVisitaMedica,
            'IdAtencion' => $this->IdAtencion,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            'Data' => $this->Data,
            // RELACIONES
            'Servicio' => $this->servicio->Nombre,
            'Medico' => $this->medico->empleado->ApellidosNombres,
        ];
    }
}

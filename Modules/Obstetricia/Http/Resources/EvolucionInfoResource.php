<?php

namespace Modules\Obstetricia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Emergencia\Http\Resources\EvolucionDiagnosticoResource;

class EvolucionInfoResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdAtencion' => $this->IdAtencion,
            'IdEvolucion' => $this->IdEvolucion,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,
            'Medico' => $this->Medico->Empleado->ApellidosNombres,
            'Prescripcion' => $this->Prescripcion,
            'RecetasFarm' =>  RecetaFarmResource::collection($this->RecetasFarm),
            'Diagnosticos' => EvolucionDiagnosticoResource::collection($this->EvolucionDiagnosticos),
        ];

    }

}

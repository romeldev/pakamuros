<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AntecedentesResource extends JsonResource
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
            'Quirurgicos' => $this->Paciente->DatosAdicionales->antecedQuirurgico,
            'Patologicos' => $this->Paciente->DatosAdicionales->antecedPatologico,
            'Obstetricos' => $this->Paciente->DatosAdicionales->antecedObstetrico,
            'Alergicos' => $this->Paciente->DatosAdicionales->antecedAlergico,
            'Familiares' => $this->Paciente->DatosAdicionales->antecedFamiliar,
            'Otros' => $this->Paciente->DatosAdicionales->antecedentes,
        ];
    }
}

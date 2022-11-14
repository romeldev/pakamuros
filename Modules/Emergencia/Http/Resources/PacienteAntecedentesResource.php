<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PacienteAntecedentesResource extends JsonResource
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
            'IdPaciente' => $this->idPaciente,
            'Otros' => $this->antecedentes,
            'Alergico' => $this->antecedAlergico,
            'Obstetrico' => $this->antecedObstetrico,
            'Quirurgico' => $this->antecedQuirurgico,
            'Familiar' => $this->antecedFamiliar,
            'Patologico' => $this->antecedPatologico,
        ];
    }
}

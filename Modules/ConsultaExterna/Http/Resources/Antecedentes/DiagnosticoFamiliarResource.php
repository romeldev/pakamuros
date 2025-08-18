<?php

namespace Modules\ConsultaExterna\Http\Resources\Antecedentes;

use Illuminate\Http\Resources\Json\JsonResource;

class DiagnosticoFamiliarResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdFamiliarDiagnostico' => $this->IdFamiliarDiagnostico,
            'IdDetalleFamiliar'   => $this->IdDetalleFamiliar,
            'IdDiagnostico'         => $this->IdDiagnostico,  
            'FechaAntecedente'         => $this->FechaAntecedente,  
            'MedicacionActual'         => $this->MedicacionActual,  
            'Descripcion' =>  $this->Diagnostico->Descripcion,
            'Codigo' =>  $this->Diagnostico->Codigo,


        ];
    }
}

<?php

namespace Modules\ConsultaExterna\Http\Resources\Antecedentes;

use Illuminate\Http\Resources\Json\JsonResource;

class DiagnosticoQuirurgicoResource extends JsonResource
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
            'IdQuirurgicoDiagnostico' => $this->IdQuirurgicoDiagnostico,
            'IdDetalleQuirurgico'   => $this->IdDetalleQuirurgico,
            'IdDiagnostico'         => $this->IdDiagnostico,
            'MedicacionActual'         => $this->MedicacionActual,  
            'FechaAntecedente'         => $this->FechaAntecedente,    
            'Descripcion' =>  $this->Diagnostico->Descripcion,
            'Codigo' =>  $this->Diagnostico->Codigo,
        ];
    }
}

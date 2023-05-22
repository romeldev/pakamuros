<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionConsultaResource extends JsonResource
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

            'AntecedentesQuirurgicos' =>  $this->Paciente->DatosAdicionales->antecedQuirurgico,
            'AntecedentesPatologicos' =>  $this->Paciente->DatosAdicionales->antecedPatologico,
            'AntecedentesObstetricos' =>  $this->Paciente->DatosAdicionales->antecedObstetrico,
            'AntecedentesAlergias' =>  $this->Paciente->DatosAdicionales->antecedAlergico,
            'AntecedentesFamiliares' =>  $this->Paciente->DatosAdicionales->antecedFamiliar,
            'AntecedentesOtros' =>  $this->Paciente->DatosAdicionales->antecedentes,

            'MotivoConsulta' =>  $this->AtencionCe->CitaMotivo,
            'ExamenClinico' =>  $this->AtencionCe->CitaExamenClinico,
        ];
    }
}

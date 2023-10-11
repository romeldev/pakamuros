<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionFormatoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // dd($this->atencionCe);
        return [
            'FechaIngreso'              => dateFormat($this->FechaIngreso),
            'HoraIngreso'               => $this->HoraIngreso,
            'HC'                        => $this->paciente->NroHistoriaClinica,
            'PacienteText'              => $this->paciente->ApellidosNombres,
            'EdadText'                  => $this->EdadText,
            'TriajePeso'                => $this->atencionCe->TriajePeso,
            'TriajeTalla'               => $this->atencionCe->TriajeTalla,
            'EspecialidadText'          => substr($this->servicioIngreso->especialidad->Nombre, 0, 32),
            'NroReferencia'             => substr($this->datosAdicionales->NroReferenciaOrigen,0,8),
            'IdFuenteFinanciamiento'    => $this->idFuenteFinanciamiento,
            // ANAMNESIS
            'CitaMotivo'                => $this->atencionCe->CitaMotivo,
            'AntecedentesPersonales'    => [
                'Quirurgico'            => $this->paciente->DatosAdicionales->antecedQuirurgico,
                'Patologico'            => $this->paciente->DatosAdicionales->antecedPatologico,
                'Alergico'              => $this->paciente->DatosAdicionales->antecedAlergico,
                'Obstetrico'            => $this->paciente->DatosAdicionales->antecedObstetrico,
                'Otros'                 => $this->paciente->DatosAdicionales->antecedentes,
            ],
            'AntecedentesFamiliares'    => $this->paciente->DatosAdicionales->antecedFamiliar,
        ];
    }
}

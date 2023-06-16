<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HistoriaEmergenciaResource extends JsonResource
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
            'IdHistoria' =>$this->IdHistoria,
            'IdMedico' =>$this->IdMedico,
            'IdAtencion' =>$this->IdAtencion,
            'Anamnesis' =>$this->Anamnesis,
            'Antecedentes' =>$this->Antecedentes,
            'Rams' =>$this->Rams,
            'Transfusiones' =>$this->Transfusiones,
            'SignosVitales' =>$this->SignosVitales,
            'ExamenFisico' =>$this->ExamenFisico,
            'DiagnosticosIngreso' =>$this->DiagnosticosIngreso,
            'ExamenesAuxiliares' =>$this->ExamenesAuxiliares,
            'Tratamiento' =>$this->Tratamiento,
            'Interconsultas' =>$this->Interconsultas,
            'ProcMedQuir' =>$this->ProcMedQuir,
            'DiagnosticosEgreso' =>$this->DiagnosticosEgreso,
            'IdDestinoAtencion' =>$this->IdDestinoAtencion,
            'FechaAlta' =>$this->FechaAlta,

            'Medico' =>$this->Medico->Empleado->ApellidosNombres,
        ];
    }
}

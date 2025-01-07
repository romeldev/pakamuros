<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsultaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $anamnesis = $this->AtencionCe->CitaMotivoJson;
        $examenFisico = $this->AtencionCe->CitaExamenClinicoJson;

        return [
            'Antecedentes' =>  [
                'Quirurgicos' => $this->Paciente->DatosAdicionales->antecedQuirurgico,
                'Patologicos' => $this->Paciente->DatosAdicionales->antecedPatologico,
                'Obstetricos' => $this->Paciente->DatosAdicionales->antecedObstetrico,
                'Alergicos' => $this->Paciente->DatosAdicionales->antecedAlergico,
                'Familiares' => $this->Paciente->DatosAdicionales->antecedFamiliar,
                'Otros' => $this->Paciente->DatosAdicionales->antecedentes,
            ],

            'Anamnesis' => [
                'MotivoConsulta' => $anamnesis->MotivoConsulta ?? null,
                'TiempoEnfermedad' => $anamnesis->TiempoEnfermedad ?? null,
                'Relato' => $anamnesis->Relato ?? null,
                'FuncionesBiologicas' => $anamnesis->FuncionesBiologicas ?? null,
            ],

            'EF' => [
                'General' => $examenFisico->General ?? null,
                'Cardiovascular' => $examenFisico->Cardiovascular ?? null,
                'Neurologico' => $examenFisico->Neurologico ?? null,
                'Locomotor' => $examenFisico->Locomotor ?? null,
                'Respiratorio' => $examenFisico->Respiratorio ?? null,
                'Abdomen' => $examenFisico->Abdomen ?? null,
                'Genitourinario' => $examenFisico->Genitourinario ?? null,
                'Otros' => $examenFisico->Otros ?? null,
            ],

            'Gestante' => $this->getGestanteObject(),
        ];
    }

    private function getAnamnesisObject()
    {
        $data = $this->AtencionCe->CitaMotivo;
        $data = json_decode($data);
        if ($data == null) {
            return (object) [
                'MotivoConsulta' => $this->AtencionCe->CitaMotivo
            ];
        } else {
            return $data;
        }
    }

    public function getExamenFisicoObject()
    {
        $data = $this->AtencionCe->CitaExamenClinico;
        $data = json_decode($data);
        if ($data == null) {
            return (object) [
                'Otros' => $this->AtencionCe->CitaExamenClinico
            ];
        } else {
            return $data;
        }
    }

    private function getGestanteObject()
    {
        $paciente = $this->Paciente;
        return [
            'AlturaUterina' => $this->AlturaUterina,
            'IdCondicionMaterna' => $this->idCondicionMaterna ?? $paciente->IdCondicionMaterna,
            'FechaParto' => optional($this->FechaParto)->format('Y-m-d'),
            'FechaUltimaMenstruacion' => optional($this->FechaUltimaMenstruacion)->format('Y-m-d') ?? optional($paciente->FechaUltimaMenstruacion)->format('Y-m-d'),
            'FechaProbableParto' => optional($this->FechaProbableParto)->format('Y-m-d') ?? optional($paciente->FechaProbableParto)->format('Y-m-d'),
            'EdadGestacionalSemanas' => $this->EdadGestacionalSemanas ?? $paciente->EdadGestacionalSemanas,
            'EdadGestacionalDias' => $this->EdadGestacionalDias ?? $paciente->EdadGestacionalDias,
        ];
    }
}

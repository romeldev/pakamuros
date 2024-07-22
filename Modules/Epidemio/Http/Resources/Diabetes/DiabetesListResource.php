<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;
use Illuminate\Http\Resources\Json\JsonResource;

class DiabetesListResource extends JsonResource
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
            'IdSeguimiento' => $this->IdSeguimiento,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'EESS' => $this->EESS,
            'Paciente' => $this->Paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'NroDocumento' => $this->Paciente->NroDocumento,
            'Edad' => $this->Edad,
            'FechaCreacion' => $this->created_at->format('Y-m-d H:i:s'),
            'UltimaActualizacion' => $this->updated_at->format('Y-m-d H:i:s'),
            'Progreso' => $this->progreso(),
        ];
    }

    private function progreso(){
        $progreso = 0;
        $progreso += $this->captacion->exists ? 12 : 0;
        $progreso += $this->laboratorio->exists ? 12 : 0;
        $progreso += $this->comorbilidad->exists ? 12 : 0;
        $progreso += $this->complicacion->exists ? 12 : 0;
        $progreso += $this->tratamiento->exists ? 12 : 0;
        $progreso += $this->datosAdicionales->exists ? 12 : 0;
        return $progreso;
    }
}

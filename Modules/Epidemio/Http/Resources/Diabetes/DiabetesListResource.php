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
            'EsControl' => $this->EsControl,
            'Paciente' => $this->Paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'NroDocumento' => $this->Paciente->NroDocumento,
            'Edad' => $this->Edad,
            'FechaCreacion' => $this->created_at->format('Y-m-d H:i:s'),
            'UltimaActualizacion' => $this->updated_at->format('d/m/Y H:i:s'), 
            'PuedeEnviar' => $this->PuedeEnviar,
            'Enviado' => $this->Enviado,
            'CodigoRespuesta' => $this->CodigoRespuesta,
            'HashResponse' => $this->HashResponse,
            'ApiResponse' => $this->ApiResponse,
            'Progreso' => $this->progreso(),
            'Alterado' => $this->Alterado,
            // datosAdicionales
            'MedicoRegistra' => $this->datosAdicionales->medicoCompleto->empleado->ApellidoPaterno
                . ' ' . $this->datosAdicionales->medicoCompleto->empleado->ApellidoMaterno
                . ' ' . $this->datosAdicionales->medicoCompleto->empleado->Nombres,

        ];
    }

    private function progreso(){
        $progreso = 0;
        $progreso += $this->captacion->exists ? 15 : 0;
        $progreso += $this->laboratorio->exists ? 15 : 0;
        $progreso += $this->comorbilidad->exists ? 15 : 0;
        $progreso += $this->complicacion->exists ? 15 : 0;
        $progreso += $this->tratamiento->exists ? 15 : 0;
        $progreso += $this->datosAdicionales->exists ? 15 : 0;
        $progreso += $this->PuedeEnviar ? 10 : 0;
        return $progreso;
    }
}

<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaSolicitudResource extends JsonResource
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
            'IdInterconsulta' => $this->IdInterconsulta,
            'IdAtencion' => $this->IdAtencion,
            'IdEvolucion' => $this->IdEvolucion,
            'IdPaciente' => $this->IdPaciente,
            'Estado' => $this->Estado,
            'IdServicio' => $this->IdServicio,
            'IdEspecialidadSolicitante' => $this->IdEspecialidadSolicitante,
            'IdMedicoSolicitante' => $this->IdMedicoSolicitante,
            'Resumen' => $this->Resumen,
            'IdMotivoInterconsulta' => $this->IdMotivoInterconsulta,
            'FechaSolicitud' => $this->FechaSolicitud,
            'IdEspecialidadSolicitada' => $this->IdEspecialidadSolicitada,

            // RELACIONES
            'EstadoItem' => $this->estadoItem,
            'EspecialidadSolicitante' => $this->EspecialidadSolicitante->Nombre,
            'MedicoSolicitante' => $this->MedicoSolicitante->Empleado->ApellidosNombres,
            'EspecialidadSolicitada' => $this->EspecialidadSolicitada->Nombre,

            'MotivoInterconsulta' => $this->MotivoInterconsulta->Descripcion,

            'Diagnosticos' => $this->InterconsultaDiagnosticos->map(function($interconsultaDiagnostico){
                return [
                    "IdDiagnostico" => $interconsultaDiagnostico->IdDiagnostico,
                    "CodigoDiagnostico" => $interconsultaDiagnostico->Diagnostico->Codigo,
                    "Diagnostico" => $interconsultaDiagnostico->Diagnostico->Descripcion,
                    "Tipo" => $interconsultaDiagnostico->Tipo
                ];
            }),
        ];
    }
}

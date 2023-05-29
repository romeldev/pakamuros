<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaShowResource extends JsonResource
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
            'IdMedicoSolicitado' => $this->IdMedicoSolicitado,
            'FechaRespuesta' => $this->FechaRespuesta,
            'Hallazgos' => $this->Hallazgos,
            'Sugerencias' => $this->Sugerencias,
            'IdTipoInterconsulta' => $this->IdTipoInterconsulta,

            // RELACIONES
            'EstadoItem' => $this->estadoItem,
            'EspecialidadSolicitante' => $this->EspecialidadSolicitante->Nombre,
            'MedicoSolicitante' => $this->MedicoSolicitante->Empleado->ApellidosNombres,
            'EspecialidadSolicitada' => $this->EspecialidadSolicitada->Nombre,
            'MotivoInterconsulta' => $this->MotivoInterconsulta->Descripcion,
            'MedicoSolicitado' => $this->MedicoSolicitado->Empleado->ApellidosNombres,
            'TipoInterconsulta' => $this->TipoInterconsulta->Descripcion,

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

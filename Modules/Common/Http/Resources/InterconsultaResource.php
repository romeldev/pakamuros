<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaResource extends JsonResource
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
            'Servicio' => $this->Servicio->Nombre,
            'EspecialidadSolicitante' => $this->EspecialidadSolicitante->Nombre,
            'MedicoSolicitante' => $this->MedicoSolicitante->empleado->ApellidosNombres,
            'EspecialidadSolicitada' => $this->EspecialidadSolicitada->Nombre,
            'MedicoSolicitado' => $this->MedicoSolicitado->Nombre,

            'MotivoInterconsulta' => $this->MotivoInterconsulta->Descripcion,
            'TipoInterconsulta' => $this->TipoInterconsulta->Descripcion,

            'IdTipoServicio' => $this->Atencion->IdTipoServicio,

            'Diagnosticos' => $this->interconsultaDiagnosticos->map(function($interconsultaDiagnostico){
                return [
                    "IdDiagnostico" => $interconsultaDiagnostico->IdDiagnostico,
                    "Diagnostico" => $interconsultaDiagnostico->diagnostico->Descripcion,
                    "IdSubclasificacionDx" => $interconsultaDiagnostico->IdSubclasificacionDx,
                    "SubclasificacionDx" => $interconsultaDiagnostico->SubclasificacionDx->Descripcion,
                    "CodigoDiagnostico" => $interconsultaDiagnostico->diagnostico->Codigo,
                    "Tipo" => $interconsultaDiagnostico->Tipo
                ];
            }),
        ];
    }
}

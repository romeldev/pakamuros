<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $estancia = $this->atencion->estanciaActual;

        return [
            'IdInterconsulta' => $this->IdInterconsulta,
            'IdEvolucion' => $this->IdEvolucion,
            'IdAtencion' => $this->IdAtencion,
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

            'Atencion' => [
                'IdAtencion' => $this->Atencion->IdAtencion,
                'IdCuenta' => $this->Atencion->IdCuenta,
                'ServicioIngreso' => $this->Atencion->ServicioIngreso->Nombre,
                'FechaHoraIngreso' => $this->Atencion->FechaHoraIngreso,
                'EstadoCuenta' => $this->Atencion->Cuenta->Estado,
                'FuenteFinanciamiento' => $this->Atencion->FuenteFinanciamiento->Descripcion,
                'CodigoAsegurado' => $this->Atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado,
            ],
            'Paciente' => [
                'IdPaciente' => $this->Paciente->IdPaciente,
                'ApellidosNombres' => $this->Paciente->ApellidosNombres,
                'NroHistoria' => $this->Paciente->NroHistoria,
                'DocIdentidad' => $this->Paciente->DocIdentidad->Descripcion,
                'NroDocumento' => $this->Paciente->NroDocumento,
                'Sexo' => $this->Paciente->Sexo->Descripcion,
                'Edad' => $this->Paciente->EdadText,
            ],

            'Estancia' => [
                'IdEstancia' => $estancia->IdEstancia,
                'Servicio' => $estancia->Servicio->Nombre,
                'Especialidad' => $estancia->Servicio->Especialidad->Nombre,
                'Cama' => $estancia->Cama->Codigo,
            ],

            'Evolucion' => [
                'IdEvolucion' => $this->Evolucion->IdEvolucion,
                'Fecha' => $this->Evolucion->Fecha,
                'IdMedico' => $this->Evolucion->IdMedico,
                'IdServicio' => $this->Evolucion->IdServicio,

                'Subjetivo' => $this->Evolucion->Subjetivo,
                'EFCardiovascular' => $this->Evolucion->EFCardiovascular,
                'EFGeneral' => $this->Evolucion->EFGeneral,
                'EFGenitourinario' => $this->Evolucion->EFGenitourinario,
                'EFLocomotor' => $this->Evolucion->EFLocomotor,
                'EFNeurologico' => $this->Evolucion->EFNeurologico,
                'EFRespiratorio' => $this->Evolucion->EFRespiratorio,
                'Otros' => $this->Evolucion->Otros,
                'Apreciacion' => $this->Evolucion->Apreciacion,
                'Prescripcion' => $this->Evolucion->Prescripcion,

                'Medico' => $this->Evolucion->Medico->Empleado->ApellidosNombres,
            ],

            // 'Evolucion' => $this->Evolucion,
        ];
    }
}

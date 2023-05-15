<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TerapiaOrdenInfoResource extends JsonResource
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
            'IdOrden' => $this->IdOrden,
            'Estado' => $this->Estado,
            'IdAtencion' => $this->IdAtencion,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            'Indicaciones' => $this->Indicaciones,
            'IdTipoTerapia' => $this->Terapia->IdTipoTerapia,
            'IdTerapia' => $this->IdTerapia,
            'Cantidad' => $this->Cantidad,
            'Frecuencia' => $this->Frecuencia,
            'Terapia' => $this->Terapia->Descripcion,
            'CodigoTerapia' => $this->Terapia->Codigo,
            'TipoTerapia' => $this->Terapia->TipoTerapia->Descripcion,
            'EstadoText' => $this->EstadoText,
            'Medico' => $this->Medico->Empleado->ApellidosNombres,
            'Servicio' => $this->Servicio->Nombre,

            'Evolucion' => $this->Evolucion,
            'Observacion' => $this->Observacion,

            'Sesiones' => $this->Sesiones->map(function($session) {
                return [
                    'IdSesion' => $session->IdSesion,
                    'IdOrden' => $session->IdOrden,
                    'IdEmpleado' => $session->IdEmpleado,
                    'Fecha' => $session->Fecha,
                    'Empleado' => $session->Empleado->ApellidosNombres,
                    'Comentario' => $session->Comentario,

                    'SignosVitales' => $session->SignosVitalesFormat,
                ];
            })->sortByDesc('IdSesion')->toArray(),

            'Info' => [
                'Paciente' => [
                    'IdPaciente' => $this->Atencion->Paciente->IdPaciente,
                    'IdTipoSexo' => $this->Atencion->Paciente->IdTipoSexo,
                    'IdTipoEdad' => $this->Atencion->Paciente->IdTipoEdad,
                    'Edad' => $this->Atencion->Paciente->Edad,
                    'ApellidosNombres' => $this->Atencion->Paciente->ApellidosNombres,
                    'Sexo' => $this->Atencion->Paciente->Sexo->Descripcion,
                    'EdadText' => $this->Atencion->EdadText,
                    'NroHistoria' => $this->Atencion->Paciente->NroHistoria,
                    'NroDocumento' => $this->Atencion->Paciente->NroDocumento,
                    'DocIdentidad' => $this->Atencion->Paciente->DocIdentidad->Descripcion,
                ],

                'Diagnosticos' => $this->Atencion->Diagnosticos->map(function($dx) {
                    return [
                        'IdDiagnostico' => $dx->IdDiagnostico,
                        'CodigoDiagnostico' => $dx->Diagnostico->Codigo,
                        'Descripcion' => $dx->Diagnostico->Descripcion,
                        'Subclasificacion' => $dx->SubclasificacionDx->Descripcion,
                    ];
                }),
            ],

        ];
    }
}

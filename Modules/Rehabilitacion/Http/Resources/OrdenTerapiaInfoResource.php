<?php

namespace Modules\Rehabilitacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrdenTerapiaInfoResource extends JsonResource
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
            'IdOrdenTerapia' => $this->IdOrdenTerapia,
            'Estado' => $this->Estado,
            'IdAtencion' => $this->IdAtencion,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            'Indicaciones' => $this->Indicaciones,
            'IdTerapia' => $this->IdTerapia,
            'Cantidad' => $this->Cantidad,
            'Frecuencia' => $this->Frecuencia,
            'Terapia' => $this->Terapia->Descripcion,
            'CodigoTerapia' => $this->Terapia->Codigo,
            'EstadoText' => $this->EstadoText,
            'Medico' => $this->Medico->Empleado->ApellidosNombres,
            'Servicio' => $this->Servicio->Nombre,

            'Evolucion' => $this->Evolucion,
            'Observacion' => $this->Observacion,

            'Procedimientos' => $this->Procedimientos->map(function($item){
                return [
                    'IdProcedimiento' => $item->IdProcedimiento,
                    'Codigo' => $item->Codigo,
                    'Descripcion' => $item->Descripcion,
                    'Indicaciones' => $item->pivot->Indicaciones,
                ];
            }),

            'Sesiones' => $this->Sesiones->map(function($session) {
                return [
                    'IdSesion' => $session->IdSesion,
                    'IdOrdenTerapia' => $session->IdOrdenTerapia,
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

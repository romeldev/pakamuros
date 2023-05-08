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
            'IdPlan' => $this->IdPlan,
            'IdTerapia' => $this->IdTerapia,
            'Cantidad' => $this->Cantidad,
            'Terapia' => $this->Terapia->Descripcion,
            'CodigoTerapia' => $this->Terapia->Codigo,
            'TipoTerapia' => $this->Terapia->TipoTerapia->Descripcion,

            'Estado' => $this->Estado,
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
                ];
            })->sortByDesc('IdSesion')->toArray(),

            'Info' => [
                'Indicaciones' => $this->TerapiaPlan->Indicaciones,
                'FechaRegistro' => $this->TerapiaPlan->Fecha,

                'Medico' => [
                    'ApellidosNombres' => $this->TerapiaPlan->Medico->Empleado->ApellidosNombres,
                    'Colegiatura' => $this->TerapiaPlan->Medico->Colegiatura,
                ],

                'Paciente' => [
                    'ApellidosNombres' => $this->Atencion->Paciente->ApellidosNombres,
                    'Sexo' => $this->Atencion->Paciente->Sexo->Descripcion,
                    'Edad' => $this->Atencion->EdadText,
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

<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EgresoResource extends JsonResource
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
            'IdAtencion' => $this->Atencion->IdAtencion,
            'IdServicio' => $this->Atencion->IdServicioEgreso,
            'IdMedico' => $this->Atencion->IdMedicoEgreso,
            'Fecha' => $this->Atencion->FechaHoraEgreso,
            'IdDestino' => $this->Atencion->IdDestinoAtencion,
            'IdTipo' => $this->Atencion->IdTipoAlta,
            'IdCondicion' => $this->Atencion->IdCondicionAlta,
            'NroActaDef' => $this->NroActaDef,
            'IdCama' => $this->Atencion->IdCamaEgreso,
            'Pronostico' => $this->Pronostico,
            'Recomendaciones' => $this->Recomendaciones,
            'Tratamientos' => $this->Tratamientos,
            'Enfermedad' => $this->EnfermedadActual,
            'Procedimientos' => $this->Procedimientos,

            'Diagnosticos' => $this->Atencion->AtencionDiagnosticosEgreso->map(function($item) {
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Codigo' => $item->Diagnostico->Codigo,
                    'Descripcion' => $item->Diagnostico->Descripcion,
                    'IdOrden' => (int) $item->IdOrden,
                    'Orden' => $item->OrdenDx->Descripcion,
                    'IdTipo' => (int) $item->IdSubClasificacion,
                    'Tipo' => $item->SubClasificacionDx->Descripcion,
                ];
            }),

            'Servicio' => $this->Atencion->ServicioEgreso->Nombre,
            'Cama' => $this->Atencion->CamaEgreso->Codigo,
            'Medico' => $this->Atencion->MedicoEgreso->Empleado->ApellidosNombres,
            'TieneAlta' => $this->Atencion->TieneAlta,
            'IdTipoServicio' => $this->Atencion->IdTipoServicio,


            'Paciente' => [
                'IdPaciente' => $this->Atencion->Paciente->IdPaciente,
                'ApellidosNombres' => $this->Atencion->Paciente->ApellidosNombres,
                'IdTipoSexo' => $this->Atencion->Paciente->IdTipoSexo,
                'Sexo' => $this->Atencion->Paciente->Sexo->Descripcion,
                'NumeroHistoria' => $this->Atencion->Paciente->NumeroHistoria,
                'NumeroArchivo' => $this->Atencion->Paciente->NumeroArchivo,
                'Edad' => $this->Atencion->EdadText,
            ],

            // datos de control
            'TieneEgreso' => $this->Atencion->TieneEgreso,
        ];
    }
}

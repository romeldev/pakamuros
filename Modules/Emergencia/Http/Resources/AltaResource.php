<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AltaResource extends JsonResource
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
            'Procedimientos' => $this->ProcQuirurgicos,

            'Diagnosticos' => $this->Atencion->AtencionDiagnosticosEgreso->map(function($item) {
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Codigo' => $item->Diagnostico->Codigo,
                    'Descripcion' => $item->Diagnostico->Descripcion,
                    'SubClasificacion' => $item->SubClasificacionDx->Descripcion,
                    'Orden' => $item->OrdenDx->Descripcion,
                    'IdOrden' => $item->idordenDx,
                ];
            }),

            'Servicio' => $this->Atencion->ServicioEgreso->Nombre,
            'Cama' => $this->Atencion->CamaEgreso->Codigo,
            'Medico' => $this->Atencion->MedicoEgreso->Empleado->ApellidosNombres,
            'TieneAlta' => $this->Atencion->TieneAlta,
            'Destino' => $this->Atencion->DestinoAtencion->Descripcion,
            'TipoAlta' => $this->Atencion->TipoAlta->Descripcion,
        ];
    }
}

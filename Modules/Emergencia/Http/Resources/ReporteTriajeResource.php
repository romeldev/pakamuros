<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReporteTriajeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $atencion = $this->atencion;
        return [
            'IdTriaje' => $this->IdTriaje,
            'TipoAtencion' => $this->TipoAtencionText,
            'FechaCreacion' => $this->FechaCreacion,


            // RELACIONES
            'IdCuenta' => optional($this->atencion)->IdCuentaAtencion ?? null,
            'Servicio' => $this->Servicio->Nombre,
            'TriajeIngreso' => $this->ingreso->servicioTriaje->Nombre,
            'Paciente' => $this->Ingreso->ApellidosNombres,
            'Medico' => $this->Usuario->ApellidosNombres,
            'Tecnico' => $this->Ingreso->Usuario->ApellidosNombres,
            'Filiacion' => $this->Ingreso->SisFiliacion->AfiliacionNroFormato,
            'Diagnosticos' => $this->TriajeDiagnosticos->map(function($tDiagnostico){
                return [
                    'IdDiagnostico' => $tDiagnostico->IdDiagnostico,
                    'Diagnostico' => $tDiagnostico->Diagnostico->Descripcion,
                    'CodigoDiagnostico' => $tDiagnostico->Diagnostico->Codigo,
                    'SubclasificacionDx' => $tDiagnostico->SubclasificacionDx->Descripcion,
                    'OrdenDx' => $tDiagnostico->OrdenDx->Descripcion,
                ];
            }),

            'Historia' => $this->ingreso->NroDocumento,
        ];
    }
}

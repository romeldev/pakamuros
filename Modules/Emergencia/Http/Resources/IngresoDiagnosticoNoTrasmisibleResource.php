<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class IngresoDiagnosticoNoTrasmisibleResource extends JsonResource
{

    public function toArray($request)
    {
        //'signosVitales','triaje','triaje.triajeDiagnosticos'
        return [
            'IdIngreso' => $this->IdIngreso,
            'IdTriaje' => $this->triaje->IdTriaje,
            'NroDocumento' => $this->NroDocumento,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
            'Paciente' => $this->ApellidoPaterno.' '.$this->ApellidoMaterno.' '.$this->Nombres,
            'MotivoConsulta' => $this->triaje->MotivoConsulta,
            'Presion' => $this->signosVitales->Presion,
            'Temperatura' => $this->signosVitales->Temp,
            'Peso' => $this->signosVitales->Peso,
            'Talla' => $this->signosVitales->Talla,
            'Pulso' => $this->signosVitales->Pulso,
            'FrecuenciaCardiaca' => $this->signosVitales->FC,
            'FrecuenciaRespirtatoria' => $this->signosVitales->Fr,
            'Cuenta' => $this->triaje->atencion->IdCuentaAtencion,
            'Fecha' => optional($this->signosVitales->FechaCreacion)->format('d/m/Y H:m'),
            'ServicioIngreso' => $this->servicioTriaje->Nombre,
            'ServicioTriaje' => $this->triaje->servicio->Nombre,
            'TipoAtencionTriaje' => $this->triaje->TipoAtencionText,
            'Diagnosticos' => $this->triaje->triajeDiagnosticos->map(function($dx){
                return $dx->diagnostico->CodigoCIE10.': '.$dx->diagnostico->Descripcion;
            })->implode('; '),
        ];
    }
}

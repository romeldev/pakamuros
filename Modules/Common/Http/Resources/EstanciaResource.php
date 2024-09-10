<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Emergencia\Http\Resources\CamaResource;

class EstanciaResource extends JsonResource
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
            'IdEstanciaHospitalaria' => $this->IdEstanciaHospitalaria,
            'IdEstancia' => $this->IdEstancia,
            'Secuencia' => $this->Secuencia,
            'FechaOcupacion' => $this->FechaOcupacion,
            'HoraOcupacion' => $this->HoraOcupacion,
            'FechaDesocupacion' => $this->FechaDesocupacion,
            'HoraDesocupacion' => $this->HoraDesocupacion,
            'IdServicio' => $this->IdServicio,
            'IdCama' => $this->IdCama,
            'DiasEstancia' => $this->DiasEstancia,
            'IdFacturacionServicio' => $this->IdFacturacionServicio,
            'IdAtencion' => $this->IdAtencion,
            'LlegoAlServicio' => $this->LlegoAlServicio,
            'idProducto' => $this->idProducto,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdUsuarioAuditoria' => $this->IdUsuarioAuditoria,

            'IdMedicoEnvia' => $this->IdMedicoEnvia,
            'IdMedicoRecibe' => $this->IdMedicoRecibe,

            'MedicoRecibe' => $this->MedicoRecibe->Empleado->ApellidosNombres,
            'MedicoEnvia' => $this->MedicoEnvia->Empleado->ApellidosNombres,

            // RELACIONES
            'FechaHoraOcupacion' => $this->FechaHoraOcupacion,
            'Servicio' => $this->Servicio->Nombre,
            'Diagnostico' => optional($this->Diagnostico)->Descripcion,
            'CodigoDiagnostico' => optional($this->Diagnostico)->CodigoCIE10,
            'EsObservacionEmergencia' => $this->Servicio->EsObservacionEmergencia,

            'IdEspecialidad' => $this->Servicio->IdEspecialidad,
            'IdTipoServicio' => $this->Servicio->IdTipoServicio,
            'TipoServicioAbreviatura' => $this->Servicio->TipoServicio->Abreviatura,

            'Cama' => $this->IdCama? new CamaResource($this->Cama) : null,
        ];
    }
}

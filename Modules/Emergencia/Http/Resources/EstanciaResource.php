<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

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
            'Secuencia' => $this->Secuencia,
            'FechaOcupacion' => $this->FechaOcupacion,
            'HoraOcupacion' => $this->HoraOcupacion,
            'FechaDesocupacion' => $this->FechaDesocupacion,
            'HoraDesocupacion' => $this->HoraDesocupacion,
            'IdServicio' => $this->IdServicio,
            'IdCama' => $this->IdCama,
            'DiasEstancia' => $this->DiasEstancia,
            'IdMedicoOrdena' => $this->IdMedicoOrdena,
            'IdFacturacionServicio' => $this->IdFacturacionServicio,
            'IdAtencion' => $this->IdAtencion,
            'LlegoAlServicio' => $this->LlegoAlServicio,
            'idProducto' => $this->idProducto,
            'IdMedicoOrdenaOrigen' => $this->IdMedicoOrdenaOrigen,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdUsuarioAuditoria' => $this->IdUsuarioAuditoria,

            // RELACIONES
            'FechaHoraOcupacion' => $this->FechaHoraOcupacion,
            'Servicio' => $this->servicio->Nombre,
            'Cama' => $this->cama->Codigo,
            'MedicoOrdena' => $this->medicoOrdena->empleado->ApellidosNombres,
            'MedicoOrdenaOrigen' => needle(needle($this->medicoOrdenaOrigen)->empleado)->ApellidosNombres,
            'Diagnostico' => $this->diagnostico->Descripcion,
            'CodigoDiagnostico' => $this->diagnostico->CodigoCIE10,
            'EsObservacionEmergencia' => $this->servicio->EsObservacionEmergencia,

            'IdEspecialidad' => $this->servicio->IdEspecialidad,
            'IdTipoServicio' => $this->servicio->IdTipoServicio,
        ];
    }
}

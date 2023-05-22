<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EstanciasInfoResource extends JsonResource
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
            // RELACIONES
            'FechaHoraOcupacion' => $this->FechaHoraOcupacion,
            'MedicoOrdena' => needle($this->medicoOrdena->empleado)->ApellidosNombres,
            'Servicio' => $this->servicio->Nombre,
        ];
    }
}

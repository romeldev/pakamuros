<?php

namespace App\Http\Resources\Emer;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class AdmisionResource extends JsonResource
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
            "IdAtencion" => $this->IdAtencion,
            "IdCuentaAtencion" => $this->IdCuentaAtencion,
            "FechaIngreso" => Carbon::createFromTimestamp(strtotime(Carbon::parse($this->FechaIngreso). $this->HoraIngreso)) ->format('Y-m-d H:i'),
            "FechaEgreso" => $this->FechaEgreso ? Carbon::createFromTimestamp(strtotime(Carbon::parse($this->FechaEgreso). $this->HoraEgreso)) ->format('Y-m-d H:i') : NULL,
            "HoraIngreso" => $this->HoraIngreso,
            "IdCamaEgreso" => $this->IdCamaEgreso,
            "IdCondicionAlta" => $this->IdCondicionAlta,
            "IdMedicoIngreso" => $this->IdMedicoIngreso,
            "IdPaciente" => $this->IdPaciente,
            "Paciente" => $this->paciente,
            "PacienteFullName" => $this->Paciente->full_name,
            "IdServicioIngreso" => $this->IdServicioIngreso,
            "ServicioIngreso" => $this->servicio,
            "idFuenteFinanciamiento" => $this->idFuenteFinanciamiento,
            "FuenteFinanciamiento" => $this->fuenteFinanciamiento->Descripcion,
            "IdEstado" => $this->facturacionCuentasAtencion->estadosCuenta->IdEstado,
            "Estado" => $this->facturacionCuentasAtencion->estadosCuenta->Descripcion,
        ];
        return parent::toArray($request);
    }
}

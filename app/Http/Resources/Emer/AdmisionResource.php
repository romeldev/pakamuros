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
        $paciente = $this->paciente;
        $facturacionCuentasAtencion = $this->facturacionCuentasAtencion;
        $estadosCuenta = $facturacionCuentasAtencion->estadosCuenta;
        $tipoAlta = $this->tipoAlta;
        $tipoServicio = $this->tipoServicio;
        $servicio = $this->servicio;
        return [
            "IdAtencion" => $this->IdAtencion,
            "IdCuentaAtencion" => $this->IdCuentaAtencion,
            "FechaIngreso" =>  Carbon::parse($this->FechaIngreso)->format('Y-m-d') .' '.$this->HoraIngreso,
            "HoraIngreso" => $this->HoraIngreso,
            "FechaEgreso" => $this->FechaEgreso ? Carbon::parse($this->FechaEgreso)->format('Y-m-d') : NULL,
            "HoraEgreso" => $this->HoraEgreso,
            "IdCamaEgreso" => $this->IdCamaEgreso,
            "IdCondicionAlta" => $this->IdCondicionAlta,
            "IdMedicoIngreso" => $this->IdMedicoIngreso,
            "IdPaciente" => $this->IdPaciente,
            "Paciente" => $paciente,
            "PacienteFullName" => $paciente->full_name,
            "hc" => $paciente->NroHistoriaClinica,
            "IdServicioIngreso" => $this->IdServicioIngreso,
            "ServicioIngreso" => $servicio,
            "ServicioIngresoText" => $servicio->Nombre,
            "TipoServicio" => $tipoServicio,
            "TipoServicioText" => $tipoServicio->Descripcion,
            "idFuenteFinanciamiento" => $this->idFuenteFinanciamiento,
            "FuenteFinanciamiento" => $this->fuenteFinanciamiento_sgh->Descripcion,
            "IdEstado" => $estadosCuenta->IdEstado,
            "Estado" => $estadosCuenta->Descripcion,
            "tipoAlta" => needle($tipoAlta)->Descripcion,
        ];
        return parent::toArray($request);
    }
}

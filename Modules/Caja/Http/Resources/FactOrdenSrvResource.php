<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FactOrdenSrvResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $paciente = needle($this->paciente);
        $abrv = strtoupper(substr($this->puntoCarga->Descripcion, 0, 1));
        return [
            'idOrdenPago' => $this->idOrdenPago,
            'FechaCreacion' => dateFormat($this->FechaCreacion, 'Y-m-d'),
            'Cuenta' => $this->IdCuentaAtencion,
            'ServicioText' => $this->servicio->Nombre,

            'idComprobantePago' => $this->idComprobantePago,
            'idCuentaAtencion' => $this->idCuentaAtencion,
            'idEstadoFacturacion' => $this->idEstadoFacturacion,
            'idOrden' => $this->idOrden,
            'IdPaciente' => $this->IdPaciente,
            'idPreventa' => $this->idPreventa,
            'idPuntoCarga' => $this->idPuntoCarga,
            'idUsuario' => $this->idUsuario,
            'idUsuarioExonera' => $this->idUsuarioExonera,
            'ImporteExonerado' => $this->ImporteExonerado,
            'Descripcion' => $this->Descripcion,
            //PACIENTE
            'pacienteText' => $paciente->FullName,
            'idDocIdentidad' => $paciente->IdDocIdentidad,
            'NroDocumento' => $paciente->NroDocumento,
            "hc" => $paciente->NroHistoriaClinica,
        ];
    }
}

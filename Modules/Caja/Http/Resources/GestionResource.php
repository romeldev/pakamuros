<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GestionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'NroSerie' => $this->NroSerie,
            'NroDocumento' => $this->NroDocumento,
            'RazonSocial' => $this->RazonSocial,
            'idTurno' => $this->idTurno,
            'cajaTurno_text' => $this->cajaTurno->Descripcion,
            'idCaja' => $this->idCaja,
            'caja_text' => $this->caja->Descripcion,
            'IdCajero' => $this->IdCajero,
            'cajero_text' => $this->cajero->FullName,
            'idFormaPago' => $this->idFormaPago,
            'formaPago_text' => $this->formaPago->Descripcion,
            //'paciente_text' => $this->paciente->FullName,
            //'NroHistoriaClinica' => $this->paciente->NroHistoriaClinica,
            'FechaCobranza' => $this->FechaCobranza,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdEstadoComprobante' => $this->IdEstadoComprobante,
           //'estadoComprobante_text' => $this->estadoComprobante->Descripcion,
        ];
        return parent::toArray($request);
    }
}

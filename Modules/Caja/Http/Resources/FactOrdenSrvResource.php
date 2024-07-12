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
        $abrv = strtoupper(substr($this->PuntoCarga->Descripcion, 0, 1));
        return [
            'IdOrdenPago'         => $this->ServicioPago->idOrdenPago,
            'IdOrden'             => $this->ServicioPago->idOrden,
            'IdTipoOrden'         => 1,
            'FechaCreacion'       => dateFormat($this->FechaCreacion, 'Y-m-d'),
            'IdCuentaAtencion'    => $this->IdCuentaAtencion,
            'ServicioText'        => optional($this->Servicio)->Nombre,
            'TotalPagar'          => formatMoney($this->TotalPendientePago),
            'IdEstadoFacturacion' => $this->IdEstadoFacturacion,
            'IdPuntoCarga'        => $this->IdPuntoCarga,
            'IdUsuario'           => $this->idUsuario,
            'IdUsuarioExonera'    => $this->idUsuarioExonera,
            'ImporteExonerado'    => $this->ImporteExonerado ?? 0,
            'Descripcion'         => $this->Descripcion,
            "EstadoFact"          => $this->EstadoFact->Descripcion,
            "EstadoFactColor"     => $this->EstadoFact->PorPagar ? 'error' : 'success',
            //PACIENTE
            'IdPaciente'          => $this->IdPaciente,
            'PacienteText'        => $paciente->FullName,
            'IdDocIdentidad'      => $paciente->IdDocIdentidad,
            'NroDocumento'        => $paciente->NroDocumento,
            "NroHistoriaClinica"  => $paciente->NroHistoriaClinica,
        ];
    }
}

<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ComprobanteDetalleResource extends JsonResource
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
            'IdComprobantePago'    => $this->IdComprobantePago,
            'NroSerie'             => $this->NroSerie,
            'NroDocumento'         => $this->NroDocumento,
            'RazonSocial'          => $this->RazonSocial,
            'RUC'                  => $this->RUC,
            'IdEstadoComprobante'  => $this->IdEstadoComprobante,
            'EstadoComprobante'    => $this->EstadoComprobante->Descripcion,
            'IdCuentaAtencion'     => $this->IdCuentaAtencion,
            'IdCaja'               => $this->IdCaja,
            'IdGestionCaja'        => $this->IdGestionCaja,
            'IdTurno'              => $this->IdTurno,
            'Turno'                => $this->Turno->Descripcion,
            'IdCajero'             => $this->IdCajero,
            'Cajero'               => $this->Cajero->FullName,
            'IdTipoPago'           => $this->IdTipoPago,
            'IdTipoComprobante'    => $this->IdTipoComprobante,
            'FechaCobranza'        => $this->FechaCobranza->format('Y-m-d H:i'),
            'Dctos'                => $this->Dctos,
            'Exoneraciones'        => $this->Exoneraciones,
            'IdPaciente'           => $this->IdPaciente,
            'Paciente'             => $this->Paciente,
            'Caja'                 => $this->Caja,
            'IdProductoSrv'        => $this->IdProductoSrv,
            'IdProducto'           => $this->IdProducto,
            'CodigoUnificado'      => $this->CodigoUnificado,
            'CodigoCPT'            => $this->CodigoCPT,
            'Codigo'               => $this->Codigo,
            'Nombre'               => $this->Nombre,
            'Cantidad'             => $this->Cantidad,
            'PrecioUnitario'       => $this->PrecioUnitario,
            'Importe'              => $this->Importe,
            'IdOrdenPagoSrv'       => $this->IdOrdenPagoSrv,
            'IdOrdenSrv'           => $this->IdOrdenSrv,
            'IdOrden'              => $this->IdOrden,
            'IdPreventa'           => $this->IdPreventa,
            'MovNumero'            => $this->MovNumero,
            'MovTipo'              => $this->MovTipo,
        ];
    }
}

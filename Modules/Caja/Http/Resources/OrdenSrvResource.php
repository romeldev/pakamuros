<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrdenSrvResource extends JsonResource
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
            'IdOrden' => $this->IdOrden,
            'IdOrdenPago' => $this->OrdenServicioPago->idOrdenPago ?? null,
            'Comprobante' => optional($this->OrdenServicioPago->ComprobantePago)->ComprobanteFMT,
            'ComprobanteEstado' => optional($this->OrdenServicioPago->ComprobantePago)->Estado->Descripcion,
            'ComprobanteColor' => optional($this->OrdenServicioPago->ComprobantePago)->Estado->Color,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'IdPaciente' => $this->IdPaciente,
            'IdCuenta' => $this->IdCuentaAtencion,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdServicioPaciente' => $this->IdServicioPaciente,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'FechaCreacion' => $this->FechaCreacion,
            'IdUsuario' => $this->IdUsuario,
            'FechaDespacho' => $this->FechaDespacho,
            'IdUsuarioDespacho' => $this->IdUsuarioDespacho,
            'IdEstadoFacturacion' => $this->IdEstadoFacturacion,
            'FechaHoraRealizaCpt' => $this->FechaHoraRealizaCpt,
            'Total' => $this->OrdenServicioPago->ServicioPagos->sum('Total'),
            'ImporteExonerado' => 0,
            'Enabled' => $this->enabled(),
            //RELACIONES
            'Estado' => $this->Estado->Descripcion,
            'EstadoColor' => $this->Estado->Color,
            'Detalles' => $this->OrdenServicioPago->ServicioPagos->map(function ($detalle) {
                return [
                    'IdOrdenPago' => $detalle->idOrdenPago,
                    'IdItem' => $detalle->idProducto,
                    'IdProducto' => $detalle->idProducto,
                    'Cantidad' => $detalle->Cantidad,
                    'Precio' => $detalle->Precio,
                    'Importe' => $detalle->Importe,
                    'Total' => $detalle->Total,
                    //RELACIONES
                    'Codigo' => $detalle->item->Codigo,
                    'Nombre' => $detalle->item->CodigoNombre,
                    'NombreItem' => $detalle->item->Nombre,
                ];
            }),
        ];
    }

    private function enabled(): bool
    {
        return !$this->OrdenServicioPago->ComprobantePago->EsValido;
    }
}

<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SrvOrdenPagoResource extends JsonResource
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
            'IdOrdenPago'          => $this->idOrdenPago,
            'IdComprobantePago'    => $this->idComprobantePago,
            'IdOrden'              => $this->idOrden,
            'ImporteExonerado'     => formatMoney($this->ImporteExonerado),
            'FechaCreacion'        => dateFormat($this->FechaCreacion, 'Y-m-d H:i:s'),
            'IdUsuario'            => $this->IdUsuario,
            'IdEstadoFacturacion'  => $this->IdEstadoFacturacion,
            'Total'                => formatMoney($this->TotalPagar),
            'IdUsuarioExonera'     => $this->idUsuarioExonera,
            'detalles'             => SrvOrdenPagoDetalleResource::collection($this->pagos),
        ];
    }
}

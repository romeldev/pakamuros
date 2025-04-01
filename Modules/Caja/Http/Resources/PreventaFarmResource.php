<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PreventaFarmResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // dd($this);
        return [
            'IdPreventa' => $this->idPreventa,
            'IdReceta' => $this->IdReceta,
            'IdAlmacen' => $this->idAlmacen,
            'IdVendedor' => $this->idVendedor,
            'IdPaciente' => $this->idPaciente,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'Total' => $this->Total,
            'IdDiagnostico' => $this->idDiagnostico,
            'IdTipoReceta' => $this->idTipoReceta,
            'IdCuenta' => $this->idCuentaAtencion,
            'IdPrescriptor' => $this->idPrescriptor,
            'FechaCreacion' => $this->FechaCreacion,
            'HoraCreacion' => $this->HoraCreacion,
            'IdUsuario' => $this->idUsuario,
            'FechaModificacion' => $this->FechaModificacion,
            'IdUsuarioModifica' => $this->idUsuarioModifica,
            'IdEstadoPreventa' => $this->idEstadoPreventa,
            'FechaHoraPrescribe' => $this->FechaHoraPrescribe,
            //RELACIONES
            'Estado' => $this->Estado->Estado,
            'EstadoColor' => $this->Estado->Color,
            'IdOrden' => $this->Orden->idOrden,
            'IdPuntoCarga' => $this->Orden->idPuntoCarga,
            'IdComprobantePago' => $this->Orden->idComprobantePago,
            'Comprobante' => optional($this->ComprobantePago)->ComprobanteFMT,
            'ComprobanteEstado' => optional($this->ComprobantePago)->Estado->Descripcion,
            'ComprobanteColor' => optional($this->ComprobantePago)->Estado->Color,
            'MovNumero' => $this->Orden->MovNumero,
            'MovTipo' => $this->Orden->MovTipo,
            'ImporteExonerado' => $this->Orden->ImporteExonerado,
            'IdUsuarioExonera' => $this->Orden->idUsuarioExonera,
            'Descripcion' => $this->Orden->Descripcion,
            'Paquete' => $this->Orden->Paquete,
            'Enabled' => $this->enabled(),


            'Detalles' => $this->Detalles->map(function($detalle){
                $saldos = $detalle->Bien->Saldos;
                $saldosFarm = $saldos->where('idAlmacen', $this->idAlmacen);
                return [
                    'IdItem' => $detalle->idProducto,
                    'IdProducto' => $detalle->idProducto,
                    'Cantidad' => $detalle->Cantidad,
                    'Precio' => $detalle->Precio,
                    'Importe' => $detalle->Importe,
                    'Total' => $detalle->Importe,
                    'Item' => $detalle->item,
                    //RELACIONES
                    'Codigo' => $detalle->Bien->Codigo,
                    'Nombre' => $detalle->Bien->CodigoNombre,
                    'NombreItem' => $detalle->Bien->Nombre,
                    'Saldos' => $detalle->Bien->Saldos,
                    'SaldosFarm' => $saldosFarm->sum('cantidad'),
                    'Hay' => $saldosFarm->sum('cantidad') >= $detalle->Cantidad,
                ];
            }),

        ];
    }

    private function enabled(): bool
    {
        return !$this->ComprobantePago->EsValido;
    }
}

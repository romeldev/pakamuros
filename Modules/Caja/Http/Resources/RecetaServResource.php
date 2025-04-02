<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaServResource extends JsonResource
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
            'IdReceta' => $this->idReceta,
            'IdCuenta' => $this->idCuentaAtencion,
            'IdServicio' => $this->idServicioReceta,
            'IdMedico' => $this->idMedicoReceta,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'Fecha' => $this->FechaReceta,
            'IdEstado' => $this->idEstado,
            'IdAtencion' => $this->IdAtencion,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,
            'IdEvolucion' => $this->IdEvolucion,
            'Enabled' => $this->enabled(),

            //RELACIONES
            'Estado' => $this->Estado->Estado,
            'EstadoColor' => $this->Estado->Color,
            'PuntoCarga' => $this->PuntoCarga->Descripcion,
            'Total' => $this->Detalles->sum('Total'),
            'ImporteExonerado' => 0,
            //OrdenLab
            // 'OrdenLab' => [
            //     'IdOrdenLaboratorio' => $this->OrdenLab->IdOrdenLaboratorio,
            //     'Estado'            => $this->OrdenLab->Estado,
            // ],
            'Seguimiento' => $this->OrdenLab->Estado,
            'SeguimientoColor' => $this->OrdenLab->EstadoColorText,
            'Comprobante' => optional($this->ComprobantePago)->ComprobanteFMT,
            'ComprobanteEstado' => optional($this->ComprobantePago)->Estado->Descripcion,
            'ComprobanteColor' => optional($this->ComprobantePago)->Estado->Color,

            'Detalles' => $this->Detalles->map(function($detalle){
                return [
                    'IdProducto' => $detalle->idItem,
                    'IdItem' => $detalle->idItem,
                    'Cantidad' => $detalle->CantidadPedida,
                    'Precio' => $detalle->Precio,
                    'Total' => $detalle->Total,
                    // 'IdEstadoDetalle' => $detalle->idEstadoDetalle,
                    'IdEstado' => $detalle->IdEstado,
                    'Observaciones' => $detalle->observaciones,
                    'IdDiagnostico' => $detalle->idDiagnostico,
                    'DxCIE10' => $detalle->Diagnostico->CodigoCIE10,
                    //RELACIONES
                    'NombreItem' => $detalle->Item->Nombre,
                    'Nombre' => $detalle->Item->CodigoNombre,
                    'Codigo' => $detalle->Item->Codigo,
                    'CodigoSIS' => $detalle->Item->codigoSIS,

                    // 'CodigoDiagnostico' => $detalle->diagnostico->Codigo,
                    // 'Diagnostico' => $detalle->diagnostico->Descripcion,
                ];
            }),

        ];
    }

    private function enabled(): bool
    {
        return !$this->ComprobantePago->EsValido;
    }
}

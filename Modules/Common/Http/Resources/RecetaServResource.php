<?php

namespace Modules\Common\Http\Resources;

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

            //RELACIONES
            'Estado' => $this->Estado->Estado,
            'EstadoColor' => $this->Estado->Color,
            'PuntoCarga' => $this->PuntoCarga->Descripcion,
            //OrdenLab
            // 'OrdenLab' => [
            //     'IdOrdenLaboratorio' => $this->OrdenLab->IdOrdenLaboratorio,
            //     'Estado'            => $this->OrdenLab->Estado,
            // ],
            'Seguimiento' => $this->OrdenLab->Estado,
            'SeguimientoColor' => $this->OrdenLab->EstadoColorText,

            'Detalles' => $this->Detalles->map(function($detalle){
                return [
                    'IdItem' => $detalle->idItem,
                    'Cantidad' => $detalle->CantidadPedida,
                    'Precio' => $detalle->Precio,
                    // 'IdEstadoDetalle' => $detalle->idEstadoDetalle,
                    'IdEstado' => $detalle->IdEstado,
                    'Observaciones' => $detalle->observaciones,
                    'IdDiagnostico' => $detalle->idDiagnostico,
                    //RELACIONES
                    // 'Nombre' => $detalle->Item->Nombre,
                    'Nombre' => $detalle->Item->CodigoNombre,
                    'Codigo' => $detalle->Item->Codigo,
                    'CodigoSIS' => $detalle->Item->codigoSIS,

                    // 'CodigoDiagnostico' => $detalle->diagnostico->Codigo,
                    // 'Diagnostico' => $detalle->diagnostico->Descripcion,
                ];
            }),

        ];
    }
}

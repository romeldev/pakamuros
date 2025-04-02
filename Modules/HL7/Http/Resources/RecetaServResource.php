<?php

namespace Modules\HL7\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaServResource extends JsonResource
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
            'HL7DefaultType' => $this->PuntoCarga->HL7DefaultType,
            'Enabled' => $this->enabled(),

            //RELACIONES
            'Estado' => $this->Estado->Estado,
            'EstadoColor' => $this->Estado->Color,
            'PuntoCarga' => $this->PuntoCarga->Descripcion,
            'Total' => $this->Detalles->sum('Total'),
            'ImporteExonerado' => 0,
            'Seguimiento' => $this->OrdenLab->Estado,
            'SeguimientoColor' => $this->OrdenLab->EstadoColorText,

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
                    //RELACIONES
                    'NombreItem' => $detalle->Item->Nombre,
                    'Nombre' => $detalle->Item->CodigoNombre,
                    'Codigo' => $detalle->Item->Codigo,
                    'CodigoSIS' => $detalle->Item->codigoSIS,
                ];
            }),
            'HL7Types' => $this->PuntoCarga->hl7Types->map(function($type){
                return [
                    'IdHL7Type' => $type->IdHL7Type,
                    'IdPuntoCarga' => $type->IdPuntoCarga,
                    'Descripcion' => $type->Descripcion,
                ];
            }),
        ];
    }

    private function enabled(): bool
    {
        // return $this->idEstado == 1;
        return true;
    }
}

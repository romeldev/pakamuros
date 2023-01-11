<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaFarmResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $this->load([
            'detalles.diagnostico',
            'detalles.item',
        ]);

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
            'IdVisitaMedica' => $this->IdVisitaMedica,


            //RELACIONES
            'Medico' => $this->medico->empleado->ApellidosNombres,
            'Servicio' => $this->servicio->Nombre,
            'Estado' => $this->estado->Estado,
            'PuntoCarga' => $this->puntoCarga->Descripcion,

            'detalles' => $this->detalles->map(function($detalle){
                return [
                    'IdItem' => $detalle->idItem,
                    'Cantidad' => $detalle->CantidadPedida,
                    'Precio' => $detalle->Precio,
                    'IdEstadoDetalle' => $detalle->idEstadoDetalle,
                    'Observaciones' => $detalle->observaciones,
                    'IdDiagnostico' => $detalle->idDiagnostico,

                    'IdVia' => $detalle->IdViaAdministracion,
                    'IdDosis' => $detalle->idDosisRecetada,
                    'Hay' => (bool) $detalle->SaldoEnRegistroReceta,

                    //RELACIONES
                    'Nombre' => $detalle->item->Nombre,
                    'CodigoDiagnostico' => $detalle->diagnostico->Codigo,
                    'Diagnostico' => $detalle->diagnostico->Descripcion,
                ];
            }),

        ];
    }
}

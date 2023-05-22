<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaShowResource extends JsonResource
{
    //TODO: no se usa aun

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
            'IdPunto' => $this->IdPuntoCarga,
            'Fecha' => $this->FechaReceta,

            'IdEstado' => $this->idEstado,
            

            //RELACIONES
            'Medico' => $this->medico->empleado->ApellidosNombres,
            'Servicio' => $this->servicio->Nombre,
            'Estado' => $this->estado->Estado,
            'Punto' => $this->puntoCarga->Descripcion,

            'IdVisitaMedica' => $this->IdVisitaMedica,


            'detalles' => $this->detalles->map(function($detalle){
                return [
                    'IdReceta' => $detalle->idReceta,
                    'IdProducto' => $detalle->idItem,
                    'IdDiagnostico' => $detalle->idDiagnostico,
                    'CodigoDiagnostico' => $detalle->diagnostico->CodigoCIE10,
                    'Cantidad' => $detalle->CantidadPedida,
                    'Nombre' => $detalle->item->Nombre,
                    'Codigo' => $detalle->item->Codigo,
                    'Observaciones' => $detalle->observaciones,
                    'IdDosis' => $detalle->idDosisRecetada,
                    'IdVia' => $detalle->IdViaAdministracion,

                    'saldoActual' => $detalle->SaldoEnRegistroReceta,
                    'Precio' => $detalle->Precio,
                    'Hay' => $this->IdPuntoCarga==5? ($detalle->SaldoEnRegistroReceta>0): ($detalle->Precio>0),

                    // relaciones
                    'CodigoDiagnostico' => $detalle->diagnostico->CodigoCIE10,
                    'Diagnostico' => $detalle->diagnostico->Descripcion,
                    'Via' => $detalle->via->Descripcion,
                    'Dosis' => $detalle->dosis->NumeroDosis,
                ];
            })
        ];
    }

}

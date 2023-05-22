<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaResource extends JsonResource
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
            'detalles' => $this->getDetallesV(),

            //RELACIONES
            'Medico' => $this->medico->empleado->ApellidosNombres,
            'Servicio' => $this->servicio->Nombre,
            'Estado' => $this->estado->Estado,

            'IdVisitaMedica' => $this->IdVisitaMedica,
            'PuntoCarga' => trim($this->puntoCarga->Descripcion),
        ];
    }

    public function getDetallesV()
    {
        $items =  [];
        foreach($this->detallesV as $detalle)
        {
            try {
                $items[] = [
                    'IdReceta' => $detalle->idReceta,
                    'IdProducto' => $detalle->idItem,
                    'IdDiagnostico' => $detalle->idDiagnostico,
                    
                    'Cantidad' => $detalle->CantidadPedida,
                    'Nombre' => $detalle->Nombre,
                    'Codigo' => $detalle->Codigo,
                    'Observaciones' => $detalle->observaciones,
                    'IdDosis' => $detalle->idDosisRecetada,
                    'IdVia' => $detalle->IdViaAdministracion,

                    'saldoActual' => $detalle->SaldoEnRegistroReceta,
                    'Precio' => $detalle->Precio,
                    'Hay' => $this->IdPuntoCarga==5? ($detalle->SaldoEnRegistroReceta>0): ($detalle->Precio>0),

                    // RELACIONES
                    'CodigoDiagnostico' => $detalle->diagnostico->Codigo,
                    'Diagnostico' => $detalle->diagnostico->Descripcion,
                    'Dosis' => $detalle->dosis->NumeroDosis,
                    'Via' => $detalle->via->Descripcion,
                ];
            } catch (\Exception $e) {
                //throw $th;
                dd($e->getMessage(), $detalle->toArray());
            }
        }

        return $items;

        // return $this->detalles->map(function($detalle) {
        //     return [
        //         'idReceta' => $detalle->idReceta,
        //         'idItem' => $detalle->idItem,
        //         'idDiagnostico' => $detalle->idDiagnostico,
        //         'CodigoDiagnostico' => $detalle->diagnostico->CodigoCIE10,
        //         'CantidadPedida' => $detalle->CantidadPedida,
        //         'NombreItem' => null,
        //         // 'NombreItem' => $detalle->item->Nombre,
        //         'CodigoItem' => null,
        //         // 'CodigoItem' => $detalle->item->Codigo,
        //         'Item' => $detalle->item,
        //         'observaciones' => $detalle->observaciones,
        //     ];
        // });
    }
}

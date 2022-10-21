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
            'IdEstado' => $this->idEstado,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'PuntoCarga' => $this->puntoCarga->Descripcion,
            'detalles' => $this->getDetalles()
        ];
    }

    public function getDetalles()
    {
        $items =  [];
        foreach($this->detalles as $detalle)
        {
            try {
                $items[] = [
                    'IdReceta' => $detalle->idReceta,
                    'IdItem' => $detalle->idItem,
                    'IdDiagnostico' => $detalle->idDiagnostico,
                    'CodigoDiagnostico' => $detalle->diagnostico->CodigoCIE10,
                    'Cantidad' => $detalle->CantidadPedida,
                    'NombreItem' => $detalle->item->Nombre,
                    'CodigoItem' => $detalle->item->Codigo,
                    'Observaciones' => $detalle->observaciones,
                    'IdDosis' => $detalle->idDosisRecetada,
                    'IdVia' => $detalle->IdViaAdministracion,

                    'saldoActual' => $detalle->SaldoEnRegistroReceta,
                    'Precio' => $detalle->Precio,
                    'Hay' => $this->IdPuntoCarga==5? ($detalle->SaldoEnRegistroReceta>0): ($detalle->Precio>0)                    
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

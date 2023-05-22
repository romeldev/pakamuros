<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaKardexResource extends JsonResource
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
            'Fecha' => $this->FechaReceta,
            'IdMedico' => $this->idMedicoReceta,
            'Medico' => $this->Medico->Empleado->ApellidosNombres,
            'Detalles' => $this->Detalles->map(function($detalle) {
                return [
                    // '_detalle' => $detalle,
                    'IdReceta' => $detalle->idReceta,
                    'IdItem' => $detalle->idItem,
                    'CantidadPedida' => $detalle->CantidadPedida,
                    'Item' => $detalle->Item->Nombre,
                    'IdVia' => $detalle->IdViaAdministracion,
                    'IdDosis' => $detalle->idDosisRecetada,
                    'Frecuencia' => $detalle->Frecuencia,
                    'Via' => $detalle->Via->Descripcion,
                    'Dosis' => $detalle->Dosis->NumeroDosis,
                    'KardexRegistros' => KardexRegistroResource::collection($detalle->KardexRegistros),
                ];
            }),
        ];
    }
}

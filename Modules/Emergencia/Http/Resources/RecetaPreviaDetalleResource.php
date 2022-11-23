<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaPreviaDetalleResource extends JsonResource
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
            'IdProducto' => $this->idItem,
            'IdDiagnostico' => $this->idDiagnostico,
            'Cantidad' => $this->CantidadPedida,
            'Nombre' => $this->item->Nombre,
            'Codigo' => $this->item->Codigo,
            'Observaciones' => $this->observaciones,
            'IdDosis' => $this->idDosisRecetada,
            'IdVia' => $this->IdViaAdministracion,

            'saldoActual' => $this->SaldoEnRegistroReceta,
            'Precio' => $this->Precio,
            'Hay' => $this->IdPuntoCarga==5? ($this->SaldoEnRegistroReceta>0): ($this->Precio>0),

            // relaciones
            'CodigoDiagnostico' => $this->diagnostico->Codigo,
            'Diagnostico' => $this->diagnostico->Descripcion,
            'Via' => $this->via->Descripcion,
            'Dosis' => $this->dosis->NumeroDosis,
        ];
    }

    public function resultado() {

    }

}

<?php

namespace Modules\Emergencia\Http\Resources;

use App\SIGH\Models\Enfermeria\catalogoVariable;
use Illuminate\Http\Resources\Json\JsonResource;

class TratamientoDosisResource extends JsonResource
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
            'IdDiaVisita' => $this->IdDiaVisita,
            'IdReceta' => $this->IdReceta,
            'IdItem' => $this->IdItem,
            'Dosis' => $this->Dosis,
            'Prorenata' => $this->DatoProrenata,

            //relaciones
            'Item' => $this->item->Nombre,
            'EstadoRecetaDetalle' => $this->recetaDetalle->estadoDetalle->Estado,
            'IdEstadoRecetaDetalle' => $this->recetaDetalle->idEstadoDetalle,
            // '_receta' => $this->receta,
            // '_RecetaDetalle' => $this->recetaDetalle
        ];
    }
}

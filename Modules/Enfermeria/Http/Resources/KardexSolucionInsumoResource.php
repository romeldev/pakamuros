<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexSolucionInsumoResource extends JsonResource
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
            'IdSolucionInsumo'          => $this->IdSolucionInsumo,
            'IdSolucion'                => $this->IdSolucion,
            'IdInsumo'                  => $this->IdInsumo,
            'Insumo'                    => $this->Insumo->Nombre,
            'Cantidad'                  => $this->Cantidad,
            'Unidad'                    => $this->Unidad,
            'Precio'                    => $this->Precio,
            'Total'                     => $this->Total,
        ];
    }
}

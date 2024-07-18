<?php

namespace Modules\SIGA\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InsumoListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        // dd($this);
        return [
            'Codigo'            => $this->CodeConcat,
            'TipoBien'          => $this->TIPO_BIEN,
            'GrupoBien'         => $this->GRUPO_BIEN,
            'ClaseBien'         => $this->CLASE_BIEN,
            'FamiliaBien'       => $this->FAMILIA_BIEN,
            'ItemBien'          => $this->ITEM_BIEN,
            'Nombre'            => $this->NOMBRE_ITEM,
            'UnidadMedidaText'  => $this->UnidadMedida->NOMBRE,
        ];
    }
}

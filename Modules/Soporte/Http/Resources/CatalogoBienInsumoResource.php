<?php

namespace Modules\Soporte\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoBienInsumoResource extends JsonResource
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
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'TipoProducto' => $this->TipoProducto,
            'Denominacion' => $this->Denominacion,
            'Concentracion' => $this->Concentracion,
            'Presentacion' => $this->Presentacion,
            'FormaFarmaceutica' => $this->FormaFarmaceutica,
        ];
    }
}

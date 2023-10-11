<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;
use Normalizer;

class CatalogoServiciosHosResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $producto = $this->producto;
        return [
            'IdProducto' => $producto->IdProducto,
            'Codigo' => $producto->Codigo,
            'Nombre' => Str::ascii(Normalizer::normalize($producto->Nombre, Normalizer::FORM_D)),
            'PrecioUnitario' => formatMoney($this->PrecioUnitario),
            'Activo' => $this->Activo,
            'SeUsaSinPrecio' => $this->SeUsaSinPrecio,
            'puntos' => $this->puntos->pluck('idPuntoCarga')->toArray(),
        ];
    }
}

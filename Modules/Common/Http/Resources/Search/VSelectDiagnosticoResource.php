<?php

namespace Modules\Common\Http\Resources\Search;

use Illuminate\Http\Resources\Json\JsonResource;

class VSelectDiagnosticoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $precio = $this->Precios->first();
        return [
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'PrecioUnitario' => formatMoney($precio->PrecioUnitario),
            'SeUsaSinPrecio' => $precio->SeUsaSinPrecio,
            'NoCubreSIS' => $this->NoCubreSIS,
            // 'puntos' => $this->puntos->pluck('idPuntoCarga')->toArray(),
            'Nombre' => $this->Nombre,
            'text' => $this->Text,
        ];
    }
}

<?php

namespace Modules\Farmacia\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class HisPrecioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'idHisPrecio' => $this->idHisPrecio,
            'idProducto' => $this->idProducto,
            'fecha' => $this->fecha,
            'PrecioCompra' => $this->PrecioCompra,
            'PrecioDistribucion' => $this->PrecioDistribucion,
            'PrecioVenta' => $this->PrecioVenta,
            'PrecioDonacion' => $this->PrecioDonacion,
            'IdUsuario' => $this->IdUsuario,
            'Codigo' => $this->Catalogo->Catalogo, // 'TipoSuministro' => $this->idTipoSuministro,
            'Nombre' => $this->Catalogo->Nombre, // 'TipoSuministro' => $this->idTipoSuministro,



        ];
    }
}

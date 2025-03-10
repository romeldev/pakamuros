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
            'idHistPrecio' => $this->idHistPrecio,
            'idProducto' => $this->idProducto,
            'fecha' => $this->fecha,
            'PrecioCompra' => $this->PrecioCompra,
          //  'PrecioCompra' => $this->PrecioCompra,
            'PrecioDistribucion' => $this->PrecioDistribucion,
            'PrecioVenta' => $this->PrecioVenta,
            'PrecioDonacion' => $this->PrecioDonacion,
            'IdUsuario' => $this->IdUsuario,
            'Codigo' => $this->catalogo->Codigo, 
            'Nombre' => $this->catalogo->Nombre,
            'idTipoSalidaBienInsumo' => $this -> catalogo->idTipoSalidaBienInsumo,
            // 'Tipo' => $this -> catalogo->tipoInsumo->Tipo,
            'tipo' => $this->catalogo->tipoInsumo ? $this->catalogo->tipoInsumo->tipo : null // Accediendo al Tipo


        ];
    }
}

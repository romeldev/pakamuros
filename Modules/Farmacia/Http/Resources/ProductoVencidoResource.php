<?php

namespace Modules\Farmacia\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoVencidoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $tiempoVigencia = $this->FechaVencimiento <= Carbon::now() ? 0 : $this->FechaVencimiento->diffInDays(Carbon::now()) + 1;
        return [
            'IdAlmacen' => $this->idAlmacen,
            'IdProducto' => $this->idProducto,
            'Lote' => $this->Lote,
            'FechaVencimiento' => $this->FechaVencimiento,
            'IdTipoSalidaBienInsumo' => $this->IdTipoSalidaBienInsumo,
            'Cantidad' => (int)$this->Cantidad,
            'Precio' => (float)$this->Precio,
            'RegistroSanitario' => $this->RegistroSanitario,
            'Almacen' => $this->Almacen->descripcion,
            'TipoSalida' => $this->TipoSalida->tipo,
            'Producto' => $this->Producto->Nombre,
            'Codigo' => $this->Producto->Codigo,
            'TiempoVigencia' => $tiempoVigencia,
            'Total' => round($this->Cantidad * $this->Precio, 2)
        ];
    }
}

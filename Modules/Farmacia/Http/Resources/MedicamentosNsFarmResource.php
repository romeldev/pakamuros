<?php

namespace Modules\Farmacia\Http\Resources;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicamentosNsFarmResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $TipoPrecioNiNs = $request->tipoPrecioNiNs;
        $producto = $this->Producto;
        return [
            'Key'           => "$producto->Codigo-$this->Lote-$this->RegistroSanitario-$this->FechaVencimiento-$this->IdTipoSalidaBienInsumo",
            'IdProducto'    => $producto->IdProducto,
            'Codigo'        => $producto->Codigo,
            'Descripcion'   => $producto->Nombre,
            'Concentracion' => $producto->Concentracion,
            'Presentacion'  => $producto->Presentacion,
            'FormaFarmaceutica' => $producto->FormaFarmaceutica,
            'IdTipoSalidaBienInsumo' => (int)$this->IdTipoSalidaBienInsumo,
            'TipoSalida'   => $this->TipoSalida->tipo,
            'Lote' => $this->Lote,
            'FechaVencimiento' => $this->FechaVencimiento->format('Y-m-d'),
            'Cantidad' => (float)$this->Cantidad,
            'IdAlmacen' => (int)$this->idAlmacen,
            'Saldo' => (float)$this->Cantidad,
            'RegistroSanitario' => $this->RegistroSanitario,
            'Precio' => $this->precio($TipoPrecioNiNs),
            // 'Precio' => $this->Precio,
        ];
    }

    private function precio($TipoPrecioNiNs)
    {
        $usarPrecioLote = request()->usarPrecioLote ?? false;
        if ($usarPrecioLote) return $this->Precio;
        switch ($TipoPrecioNiNs) {
            case CatalogoBienInsumo::PRECIO_COMPRA:
                return $this->Producto->PrecioCompra;
            case CatalogoBienInsumo::PRECIO_DISTRIBUCION:
                return $this->Producto->PrecioDistribucion;
            case CatalogoBienInsumo::PRECIO_VENTA_CONTADO:
                $precio = $this->Producto->Precios->first();
                return $precio->PrecioUnitario;
            case CatalogoBienInsumo::PRECIO_DONACION:
                return $this->Producto->PrecioDonacion;
        }
    }
}

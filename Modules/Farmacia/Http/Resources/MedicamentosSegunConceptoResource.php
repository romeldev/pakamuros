<?php

namespace Modules\Farmacia\Http\Resources;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicamentosSegunConceptoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $TipoPrecioNiN = $request->tipoPrecioNiN;
        return [
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Nombre,
            'Concentracion' => $this->Concentracion,
            'Presentacion' => $this->Presentacion,
            'FormaFarmaceutica' => $this->FormaFarmaceutica,
            'IdTipoSalidaBienInsumo' => $this->IdTipoSalidaBienInsumo,
            'TipoSalida' => $this->tipoSalida->tipo,
            'Precio' => $this->precio($TipoPrecioNiN),
        ];
    }

    private function precio($TipoPrecioNiN)
    {
        switch ($TipoPrecioNiN) {
            case CatalogoBienInsumo::PRECIO_COMPRA:
                return $this->PrecioCompra;
            case CatalogoBienInsumo::PRECIO_DISTRIBUCION:
                return $this->PrecioDistribucion;
            case CatalogoBienInsumo::PRECIO_VENTA_CONTADO:
                $precio = $this->precios->first();
                return $precio->PrecioUnitario;
            case CatalogoBienInsumo::PRECIO_DONACION:
                return $this->PrecioDonacion;
        }
    }
}

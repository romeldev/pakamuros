<?php

namespace Modules\Farmacia\Http\Resources;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicamentosNiFarmResource extends JsonResource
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
        $saldos = $this->SaldosCalc;
        $saldosFarm = $saldos->where('IdAlmacen', $request->IdFarmacia);
        return [
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Nombre,
            'Concentracion' => $this->Concentracion,
            'Presentacion' => $this->Presentacion,
            'FormaFarmaceutica' => $this->FormaFarmaceutica,
            'IdTipoSalidaBienInsumo' => $this->idTipoSalidaBienInsumo,
            'TipoSalida' => $this->tipoSalida->tipo,
            'Precio' => $this->precio($TipoPrecioNiNs),
           // 'PrecioUnitario' => $this->precios->PrecioUnitario,
            //'PrecioUnitario' => $this->PrecioUnitario,
            // 'Precio' => $this->PrecioUnitario,
            'PrecioDistribucion' => $this->PrecioDistribucion,
            'SaldoFarm' => $saldosFarm->sum('Saldo'),
            'StockGeneral' => $saldos->sum('Ingreso'),
        ];
    }

    private function precio($TipoPrecioNiNs)
    {
        // dd($TipoPrecioNiNs);
      switch ($TipoPrecioNiNs) {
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

<?php

namespace Modules\Farmacia\Http\Resources;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class InventarioCabeceraDetalleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $fechaVencimiento = Carbon::parse($this->FechaVencimiento);
        $TipoPrecioNiNs = $request->tipoPrecioNiNs;
        return [
            'idInventario' => $this->idInventario,
            'idCabeceraDetalle'=> $this->idCabeceraDetalle,
            'idProducto' => $this->idProducto,
            'Lote' => $this->Lote,
           // 'FechaVencimiento' => $this->FechaVencimiento->format('d-m-Y H:i'),
           'FechaVencimiento' => $fechaVencimiento->format('Y-m-d'),
            'IdTipoSalidaBienInsumo' => $this->IdTipoSalidaBienInsumo,
            'ts'=> $this->tipoSalida->tipo,

            'Cantidad' => $this->Cantidad,
            'Precio' => $this->Precio,
            'RegistroSanitario' => $this->RegistroSanitario,
            'CantidadSaldo' => $this->CantidadSaldo,
            'CantidadFaltante' => $this->CantidadFaltante,
            'CantidadSobrante' => $this->CantidadSobrante,
            'EsHistoricoSaldo' => $this->EsHistoricoS,
        

            //'Precio' => $this->precio($TipoPrecioNiNs),
           // 'PrecioUnitario' => $this->precios->PrecioUnitario,
            //'PrecioUnitario' => $this->PrecioUnitario,
            // 'Precio' => $this->PrecioUnitario,
           // 'PrecioDistribucion' => $this->PrecioDistribucion,
        ];
    }

    // private function precio($TipoPrecioNiNs)
    // {
    //     // dd($TipoPrecioNiNs);
    //   switch ($TipoPrecioNiNs) {
    //         case CatalogoBienInsumo::PRECIO_COMPRA:
    //             return $this->PrecioCompra;
    //         case CatalogoBienInsumo::PRECIO_DISTRIBUCION:
    //             return $this->PrecioDistribucion;
    //         case CatalogoBienInsumo::PRECIO_VENTA_CONTADO:
    //             $precio = $this->precios->first();
    //             return $precio->PrecioUnitario;
    //         case CatalogoBienInsumo::PRECIO_DONACION:
    //             return $this->PrecioDonacion;
    //     }
    // }
}

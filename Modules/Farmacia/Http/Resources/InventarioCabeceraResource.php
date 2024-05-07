<?php

namespace Modules\Farmacia\Http\Resources;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Http\Resources\Json\JsonResource;

class InventarioCabeceraResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
      //  $TipoPrecioNiNs = $request->tipoPrecioNiNs;
        return [
            'idInventario' => $this->idInventario,
            'idCabecera' => $this->idCabecera,
            'idProducto' => $this->idProducto,
            'codigo'=>$this->catalogoBienInsumo->Codigo,
            'nombreProducto'=>$this->catalogoBienInsumo->Nombre,
            'Cantidad' => $this->Cantidad,
            'nombreProducto' => $this->catalogoBienInsumo->Nombre,
            
            'codigo' => $this->catalogoBienInsumo->Codigo,
            'tipoSalida' => $this->catalogoBienInsumo->idTipoSalidaBienInsumo,
           // 'tiposSalidaB' => $this->TipoSalidaBienInsumo->tipo,
          
         
            'Precio' => $this->Precio,
            'Total' => $this->Total,
            'CantidadSaldo' => $this->CantidadSaldo,
            'CantidadFaltante' => $this->CantidadFaltante,
            'CantidadSobrante' => $this->CantidadSobrante,

            //
        //    'Lote' => $this->Lote,
          //  'FechaVencimiento' => $this->FechaVencimiento->format('d-m-Y'),
            //'IdTipoSalidaBienInsumo' => $this->IdTipoSalidaBienInsumo,
         //   'Cantidad' => $this->Cantidad,
          //  'Precio' => $this->Precio,
         //   'RegistroSanitario' => $this->RegistroSanitario,
            // 'CantidadSaldo' => $this->CantidadSaldo,
            // 'CantidadFaltante' => $this->CantidadFaltante,
            // 'CantidadSobrante' => $this->CantidadSobrante,
            // 'EsHistoricoSlado' => $this->EsHistoricoSlado,
        

          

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

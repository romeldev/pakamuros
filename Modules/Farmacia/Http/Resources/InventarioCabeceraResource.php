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

        ];
    }

}

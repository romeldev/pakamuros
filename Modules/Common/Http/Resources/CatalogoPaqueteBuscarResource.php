<?php

namespace Modules\Common\Http\Resources;

use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Models\Consultorio;

class CatalogoPaqueteBuscarResource extends JsonResource
{   
    
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {   
        $IdsFarmacia = $request->IdServicio ? Consultorio::find($request->IdServicio)->Farmacias->pluck('idAlmacen') : null;
        return [
            'IdFactPaquete' => $this->idFactPaquete,
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Descripcion,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'Total' => $this->calTotal(),

            'Detalles' => $this->choiceDinamicDetails()->map(function($producto) use($IdsFarmacia) {

                $precio = $producto->Precios->count()? $producto->Precios->first()->PrecioUnitario:  0;

                if($this->IdPuntoCarga==PuntoCarga::FARMACIA) {
                    $SaldosFarm = $producto->Saldos->whereIn('idAlmacen', $IdsFarmacia/*request()->IdFarmacia*/);
                    $SaldosFarm = $SaldosFarm->sum('cantidad');

                    $StockGeneral = $producto->Saldos->sum('cantidad');
                }else {
                    $SaldosFarm = null;
                    $StockGeneral = null;
                }

                return [
                    'IdProducto' => $producto->IdProducto,
                    'Codigo' => $producto->Codigo,
                    'Nombre' => $producto->Nombre,
                    'Cantidad' => (int) $producto->pivot->Cantidad,
                    '_Precios' => $producto->Precios,
                    '_Saldos' => $producto->Saldos,

                    'SaldoFarm' => $SaldosFarm,
                    'StockGeneral' =>$StockGeneral,

                    'Precio' => $precio,
                    'TipoProducto' => $producto->TipoProducto,
                    'EsControlado' => $producto->EsControlado,
                ];
            })
        ];

    }

    public function calTotal()
    {
        return $this->choiceDinamicDetails()->sum(function($producto) {
            $precio = $producto->Precios->count()? $producto->Precios->first()->PrecioUnitario:  0;
            return $precio * $producto->pivot->Cantidad;
        });
    }

    public function choiceDinamicDetails()
    {
        if($this->IdPuntoCarga == PuntoCarga::FARMACIA) {
            return $this->DetallesBienesInsumos;
        }else {
            return $this->DetallesServicios;
        }
    }
}

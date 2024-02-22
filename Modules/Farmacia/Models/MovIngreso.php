<?php

namespace Modules\Farmacia\Models;

use Carbon\Carbon;

class MovIngreso extends FarmMovimiento
{
    // protected $primaryKey   = "MovNumero";
    protected $attributes = [
        'MovTipo' => 'E',
    ];

    protected static function booted()
    {
        static::addGlobalScope('MovIngreso', function ($query) {
            $query->where('MovTipo', 'E');
        });
    }

    public function storeNotaIngDetalles($detalles){
        if (count($detalles) == 0) {
            throw new \Exception("No existe productos");
        }
        $currentDate = Carbon::now()->format('d-m-Y H:i:s');
        $lnItem = 1;
        foreach ($detalles as $key => $detalle) {
            $farmMovDet = new FarmMovimientoDetalle();
            $farmMovDet->MovNumero      = $this->MovNumero;
            $farmMovDet->MovTipo        = 'S';
            $farmMovDet->Cantidad        = $detalle['Cantidad'];
            $farmMovDet->FechaVencimiento = $detalle['FechaVencimiento'];
            $farmMovDet->idProducto     = $detalle['IdProducto'];
            $farmMovDet->Lote             = $detalle['Lote'];
            $farmMovDet->Precio           = $detalle['Precio'];
            // $farmMovDet->RegistroSanitario
            $farmMovDet->IdTipoSalidaBienInsumo = $detalle['FechaVencimiento'];
            $farmMovDet->Item            = $lnItem;
            // $itemNumber++;
        }

    }
}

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

    public function storeDetalles($detalles)
    {
        if (count($detalles) == 0) {
            throw new \Exception("No existe productos");
        }
        $currentDate = Carbon::now()->format('d-m-Y H:i:s');
        $lnItem = 1;
        $newMovDetalles = collect([]);
        foreach ($detalles as $key => $detalle) {
            $detalle['DocumentoNumero'] = $this->DocumentoNumero;
            $detalle['IdAlmanceDestino'] = $this->idAlmacenDestino;
            $detalle['MovNumero'] = $this->MovNumero;
            $detalle['FechaMovimiento'] = $currentDate;
            $detalle['Item'] = $lnItem;
            $farmMovDet = FarmMovimientoDetalle::storeIngreso($detalle);
            $lnItem++;
            $newMovDetalles->push($farmMovDet);
        }
        return $newMovDetalles;
    }
}

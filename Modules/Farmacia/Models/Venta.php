<?php

namespace Modules\Farmacia\Models;

class Venta extends FarmMovimientoVenta
{
    protected $primaryKey   = "movNumero";

    protected static function booted()
    {
        static::addGlobalScope('MovVenta', function ($query) {
            $query->where('movTipo', 'S');
        });
    }
}

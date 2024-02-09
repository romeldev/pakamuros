<?php

namespace Modules\Farmacia\Models;

class Ingreso extends FarmMovimiento
{
    protected $primaryKey   = "MovNumero";

    protected static function booted()
    {
        static::addGlobalScope('MovIngreso', function ($query) {
            $query->where('MovTipo', 'E');
        });
    }
}

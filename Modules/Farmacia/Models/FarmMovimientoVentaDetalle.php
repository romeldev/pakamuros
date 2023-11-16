<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Compoships;

class FarmMovimientoVentaDetalle extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmMovimientoVentasDetalle";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = null;

    protected $fillable = [
        'MovNumero',
        'MovTipo',
        'idProducto',
        'cantidad',
        'precio',
        'total'
    ];
}

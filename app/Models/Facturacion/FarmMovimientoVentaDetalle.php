<?php

namespace App\Models\Facturacion;

use App\Models\ModelSIGH;
use App\Models\Paciente;
use Awobaz\Compoships\Compoships;
use Modules\Caja\Models\FarmPreVenta;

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

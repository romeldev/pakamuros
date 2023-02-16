<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class FactServicioPago extends ModelSIGH {

    protected $table = 'FacturacionServicioPagos';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'idOrdenPago',  //PK
        'idProducto',   //PK
        'Cantidad',
        'Precio',
        'Total',
    ];

    protected $casts = [
        'idOrdenPago' => 'integer',
        'idProducto' => 'integer',
        'Precio' => 'float',
        'Total' => 'float',
    ];

}

<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;

class CatalogoServicioPto extends ModelSIGH {

    protected $table = 'FactCatalogoServiciosPtos';

    protected $primaryKey = 'no_id';

    protected $fillable = [
        'idPuntoCarga',
        'idProducto',
        'EsPreVenta',
    ];

    protected $casts = [
        'idPuntoCarga' => 'integer',
        'idProducto' => 'integer',
        'EsPreVenta' => 'boollean',
    ];

}

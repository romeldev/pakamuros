<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class CatalogoPaqueteDetalleV extends ModelSIGH {

    protected $table = 'ViewFacturacionCatalogoPaquetes';

    protected $primaryKey = 'idFactPaquete';

    protected $fillable = [
        'idPuntoCarga',
        'idProducto',
        'Cantidad',
        'Precio',
        'Importe',
        'Codigo',
        'Nombre',
    ];

    protected $casts = [
        'idPuntoCarga' => 'integer',
        'idProducto' => 'integer',
        'Cantidad' => 'integer',
    ];
}

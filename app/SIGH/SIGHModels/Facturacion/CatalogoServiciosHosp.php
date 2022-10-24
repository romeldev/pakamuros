<?php

namespace App\SIGH\SIGHModels\Facturacion;

use App\Models\ModelSIGH;

class CatalogoServiciosHosp extends ModelSIGH {

    protected $table = 'FactCatalogoServiciosHosp';

    protected $primaryKey = 'IdFinanciamientoCatalogo';

    protected $fillable = [
        'PrecioUnitario',
        'IdProducto',
        'IdTipoFinanciamiento',
        'Activo',
        'SeUsaSinPrecio',
    ];

    protected $casts = [
        'IdProducto' => 'integer',
        'IdTipoFinanciamiento' => 'integer',
        'Activo' => 'boolean',
        'SeUsaSinPrecio' => 'boolean',
    ];
}
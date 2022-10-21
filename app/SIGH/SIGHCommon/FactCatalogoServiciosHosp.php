<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class FactCatalogoServiciosHosp extends ModelSIGH {

    protected $table = 'FactCatalogoServiciosHosp';
    protected $primaryKey = 'IdFinanciamientoCatalogo';

    protected $fillable = [
        'IdFinanciamientoCatalogo',
        'PrecioUnitario',
        'IdProducto',
        'IdTipoFinanciamiento',
        'Activo',
        'SeUsaSinPrecio',
    ];
}
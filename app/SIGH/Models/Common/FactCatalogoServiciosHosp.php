<?php

namespace App\SIGH\Models\Common;

use App\Models\Mantenimiento\FactCatalogoServiciosPtos;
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

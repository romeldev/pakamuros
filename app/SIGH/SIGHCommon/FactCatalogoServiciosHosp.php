<?php

namespace App\SIGH\SIGHCommon;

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
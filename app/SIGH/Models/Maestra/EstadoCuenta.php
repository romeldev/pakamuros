<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class EstadoCuenta extends ModelSIGH {

    protected $table = 'EstadosCuenta';

    protected $primaryKey = 'IdEstado';

    const ABIERTO = 1;
    const PAGADO = 4;
    const CERRADO = 5;
    const ANULADO = 9;
    const CON_ALTA_MEDICA = 10;
    const ALTA_MEDICA = 10;

    protected $fillable = [
        'Descripcion',
        'Color',
    ];
}

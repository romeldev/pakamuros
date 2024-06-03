<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class PuntoCarga extends ModelSIGH {

    protected $table = 'FactPuntosCarga';

    protected $primaryKey = 'IdPuntoCarga';

    CONST ADMISION_CE = 6;
    CONST ADMISION_EMER = 10;
    CONST FARMACIA = 5;

    protected $fillable = [
        'Descripcion',
        'TipoPunto',
        'IdUPS',
        'idServicio',
    ];

    protected $casts = [
        'IdUPS' => 'integer',
        'idServicio' => 'integer',
    ];
}

<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class EstadoCuenta extends ModelSIGH {

    protected $table = 'EstadosCuenta';

    protected $primaryKey = 'IdEstado';

    protected $fillable = [
        'Descripcion',
    ];
}

<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class EstadoCama extends ModelSIGH {

    protected $table = 'EstadosCama';

    protected $primaryKey = 'IdEstadoCama';

    const DISPONIBLE = 1;
    const RESERVADA = 2;
    const OCUPADA = 3;
    const NECESITA_LIMPIEZA = 4;
    const NECESITA_REPARACION = 5;
    const NO_DISPONIBLE = 6;

    protected $fillable = [
        'Descripcion',
        'Color',
    ];
}

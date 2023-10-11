<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class EstadoCita extends ModelSIGH {

    protected $table = 'TiposEstadosCita';

    protected $primaryKey = 'IdEstadoCita';

    const SEPARADA = 1;
    const ATENDIDA = 2;
    const PAGADA = 4;
    const VENCIDA = 9;

    protected $fillable = [
        'Descripcion',
    ];
}

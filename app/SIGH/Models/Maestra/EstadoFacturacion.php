<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class EstadoFacturacion extends ModelSIGH {

    protected $table = 'EstadosFacturacion';

    protected $primaryKey = 'IdEstadoFacturacion';

    const ATENDIDO = 1;

    protected $fillable = [
        'Descripcion',
        'Color',
    ];
}

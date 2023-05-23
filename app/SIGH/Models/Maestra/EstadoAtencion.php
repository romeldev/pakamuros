<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class EstadoAtencion extends ModelSIGH {

    protected $table = 'EstadosAtencion';

    protected $primaryKey = 'IdEstadoAtencion';

    const ANULADO = 0;
    const REGISTRADO = 1;
    const CERRADO = 2;
    const AUSENTE = 3;

    protected $fillable = [
        'Descripcion',
        'Color',
    ];
}

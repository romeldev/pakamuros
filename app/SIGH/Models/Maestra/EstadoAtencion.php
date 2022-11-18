<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class EstadoAtencion extends ModelSIGH {

    protected $table = 'EstadosAtencion';

    protected $primaryKey = 'IdEstadoAtencion';

    protected $fillable = [
        'Descripcion'
    ];
}

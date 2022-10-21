<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class EstadoAtencion extends ModelSIGH {

    protected $table = 'EstadosAtencion';

    protected $primaryKey = 'IdEstadoAtencion';

    protected $fillable = [
        'Descripcion'
    ];
}

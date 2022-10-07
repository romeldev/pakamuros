<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class Gravedad extends ModelSIGH {

    protected $table = 'TiposGravedadAtencion';

    protected $primaryKey = 'IdTipoGravedad';

    protected $fillable = [
        'Descripcion',
    ];
}

<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class TipoNumeracionHistoria extends ModelSIGH {

    protected $table = 'TiposNumeracionHistoria';

    protected $primaryKey = 'IdTipoNumeracion';

    protected $casts = [
        'Descripcion',
    ];
}

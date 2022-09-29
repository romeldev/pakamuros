<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class TipoNumeracionHistoria extends ModelSIGH {

    protected $table = 'TiposNumeracionHistoria';
    
    protected $primaryKey = 'IdTipoNumeracion';

    protected $casts = [
        'Descripcion',
    ];
}
<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class TipoCama extends ModelSIGH {

    protected $table = 'TiposCama';

    protected $primaryKey = 'IdTipoCama';

    protected $fillable = [
        'Descripcion',
    ];
}
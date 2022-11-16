<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class TipoCama extends ModelSIGH {

    protected $table = 'TiposCama';

    protected $primaryKey = 'IdTipoCama';

    protected $fillable = [
        'Descripcion',
    ];
}

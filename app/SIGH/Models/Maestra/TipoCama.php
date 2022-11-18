<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoCama extends ModelSIGH {

    protected $table = 'TiposCama';

    protected $primaryKey = 'IdTipoCama';

    protected $fillable = [
        'Descripcion',
    ];
}

<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class TipoReferencia extends ModelSIGH {

    protected $table = 'TiposReferencia';

    protected $primaryKey = 'IdTipoReferencia';

    protected $fillable = [
        'Descripcion'
    ];
}

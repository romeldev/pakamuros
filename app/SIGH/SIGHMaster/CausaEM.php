<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class CausaEM extends ModelSIGH {

    protected $table = 'EmergenciaCausaExternaMorbilidad';

    protected $primaryKey = 'IdCausaExternaMorbilidad';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'MotivoSEM',
    ];
}

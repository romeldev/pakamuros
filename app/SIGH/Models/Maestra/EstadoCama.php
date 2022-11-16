<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class EstadoCama extends ModelSIGH {

    protected $table = 'EstadosCama';

    protected $primaryKey = 'IdEstadoCama';

    protected $fillable = [
        'Descripcion',
    ];
}

<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class CondicionOcupacion extends ModelSIGH {

    protected $table = 'TiposCondicionOcupacion';

    protected $primaryKey = 'IdCondicionOcupacion';

    protected $fillable = [
        'Descripcion',
    ];
}

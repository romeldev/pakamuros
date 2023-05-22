<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class SuSaludUPS extends ModelSIGH {

    protected $table = 'SuSalud_ups';

    protected $primaryKey = 'Codigo';

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];
}

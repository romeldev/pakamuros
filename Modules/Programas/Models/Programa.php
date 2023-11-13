<?php

namespace Modules\Programas\Models;

use App\Models\ModelSIGH;

class Programa extends ModelSIGH {

    protected $table = 'Programas';

    protected $primaryKey = 'IdPrograma';

    const MATERNO = 1;

    protected $fillable = [
        'Descripcion',
    ];

    protected $casts = [
    ];
}

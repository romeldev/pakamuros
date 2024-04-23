<?php

namespace App\Models\Authorization;

use App\Models\ModelSIGH;

class Permiso extends ModelSIGH
{
    protected $table = 'Permisos';
    protected $primaryKey = 'IdPermiso';

    protected $fillable = [
        'IdPermiso',
        'Descripcion',
        'Modulo',
    ];
}

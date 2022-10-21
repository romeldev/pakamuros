<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class Establecimiento extends ModelSIGH {

    protected $table = 'Establecimientos';
    protected $primaryKey = 'IdEstablecimiento';

    protected $fillable = [
        'Codigo',
        'Nombre',
        'IdDistrito',
        'IdTipo',
    ];
}
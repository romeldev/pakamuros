<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class Pais extends ModelSIGH {

    protected $table = 'Paises';
    protected $primaryKey = 'IdPais';

    protected $fillable = [
        'IdPais',
        'Codigo',
        'Nombre',
    ];
}
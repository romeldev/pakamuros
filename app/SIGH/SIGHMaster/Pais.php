<?php

namespace App\SIGH\SIGHMaster;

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
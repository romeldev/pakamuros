<?php

namespace App\SIGH\SIGHCommon;

class Pais extends ModelSIGH {

    protected $table = 'Paises';
    protected $primaryKey = 'IdPais';

    protected $fillable = [
        'IdPais',
        'Codigo',
        'Nombre',
    ];
}
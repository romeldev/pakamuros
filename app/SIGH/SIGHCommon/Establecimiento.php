<?php

namespace App\SIGH\SIGHCommon;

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
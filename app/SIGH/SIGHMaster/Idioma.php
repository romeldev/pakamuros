<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class Idioma extends ModelSIGH {

    protected $table = 'TiposIdiomas';
    
    protected $primaryKey = 'IdIdioma';

    protected $fillable = [
        'Codigo',
        'Lengua',
    ];

    protected $casts = [
        'IdIdioma' => 'integer'
    ];
}
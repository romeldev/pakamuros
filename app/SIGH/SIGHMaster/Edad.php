<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class Edad extends ModelSIGH {

    protected $table = 'TiposEdad';
    
    protected $primaryKey = 'IdTipoEdad';

    protected $fillable = [
        'IdTipoEdad',
        'Codigo',
        'Descripcion',
        'tipoEdadSEM',
    ];

    protected $casts = [
        'IdTipoEdad' => 'integer'
    ];
}
<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class Ocupacion extends ModelSIGH {

    protected $table = 'TiposOcupacion';
    
    protected $primaryKey = 'IdTipoOcupacion';

    protected $fillable = [
        'descripcion',
        'lolcli',
    ];

    protected $casts = [
        'IdTipoOcupacion' => 'integer'
    ];
}
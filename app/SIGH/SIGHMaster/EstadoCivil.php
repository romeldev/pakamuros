<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class EstadoCivil extends ModelSIGH {

    protected $table = 'TiposEstadoCivil';
    
    protected $primaryKey = 'IdEstadoCivil';

    protected $fillable = [
        'Descripcion',
        'lolcli',
        'sip2000',
    ];

    protected $casts = [
        'IdEstadoCivil' => 'integer'
    ];
}
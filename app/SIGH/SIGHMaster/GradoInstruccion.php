<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class GradoInstruccion extends ModelSIGH {

    protected $table = 'TiposGradoInstruccion';
    
    protected $primaryKey = 'IdGradoInstruccion';

    protected $fillable = [
        'Descripcion',
        'sip2000',
    ];

    protected $casts = [
        'IdGradoInstruccion' => 'integer'
    ];
}
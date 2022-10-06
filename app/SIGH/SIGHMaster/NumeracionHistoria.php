<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class NumeracionHistoria extends ModelSIGH {

    protected $table = 'TiposNumeracionHistoria';
    
    protected $primaryKey = 'IdTipoNumeracion';

    protected $fillable = [
        'Descripcion',
    ];

    protected $casts = [
        'IdTipoNumeracion' => 'integer'
    ];
}
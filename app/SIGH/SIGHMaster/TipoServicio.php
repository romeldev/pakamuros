<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class TipoServicio extends ModelSIGH {

    protected $table = 'TiposServicio';
    
    protected $primaryKey = 'IdTipoServicio';

    protected $fillable = [
        'Descripcion',
        'Abreviatura',
        'Color',
    ];
}
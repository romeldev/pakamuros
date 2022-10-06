<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class Procedencia extends ModelSIGH {

    protected $table = 'TiposProcedencia';
    
    protected $primaryKey = 'IdProcedencia';

    protected $fillable = [
        'Descripcion',
    ];

    protected $casts = [
        'IdProcedencia' => 'integer'
    ];
}
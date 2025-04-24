<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class BalanceHidricoParametro extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'EnfBhParametros';

    protected $primaryKey = 'IdParametro';

    public $timestamps = false;
    
    CONST INGRESO = 'I';
    CONST EGRESO  = 'E';
    CONST OXIDACION = 16;
    CONST BASALES = 28;

    protected $fillable = [
        'Nombre',
        'Codigo',
        'Tipo',
        'Editable',
        'G1',
        'G2',
        'Orden',
        'Codigo',
    ];

    protected $casts = [
        'Orden' => 'integer',
        'Editable' => 'boolean',
        'Codigo' => 'string',
    ];

}


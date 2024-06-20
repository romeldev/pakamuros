<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Servicio;

class BalanceHidricoParametro extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'EnfBhParametros';

    protected $primaryKey = 'IdParametro';

    public $timestamps = false;
    
    CONST INGRESO = 'I';
    CONST EGRESO  = 'E';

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


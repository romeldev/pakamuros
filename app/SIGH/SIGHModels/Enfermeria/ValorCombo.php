<?php

namespace App\SIGH\SIGHModels\Enfermeria;

use App\Models\ModelSIGH;

class ValorCombo extends ModelSIGH {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'Enfermeria_ValoresCombo';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'IdCuentaAtencion',
        'IdVisita',
        'IdVariable',
        'IdValorCombo',
    ];

    protected $casts = [
        'IdCuentaAtencion' => 'integer',
        'IdVisita' => 'integer',
        'IdVariable' => 'integer',
        'IdValorCombo' => 'integer',
    ];
}

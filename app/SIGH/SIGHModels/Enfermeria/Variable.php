<?php

namespace App\SIGH\SIGHModels\Enfermeria;

use App\Models\ModelSIGH;

class Variable extends ModelSIGH {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'Enfermeria_Variables';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'IdCuentaAtencion',
        'IdVisita',
        'IdVariable',
        'VariableDato',
    ];

    protected $casts = [
        'IdCuentaAtencion' => 'integer',
        'IdVisita' => 'integer',
        'IdVariable' => 'integer',
    ];

    public function catalogoVariable()
    {
        return $this->belongsTo(CatalogoVariable::class, 'IdVariable', 'IdVariable');
    }
}

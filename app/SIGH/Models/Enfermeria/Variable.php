<?php

namespace App\SIGH\Models\Enfermeria;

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

    // public function getVariableDatoAttribute() {
    //     $value = $this->attributes['VariableDato'];
    //     if($this->IdVariable==3 && strlen($value)) {
    //         $value = substr($value.'      ', 0, 6);
    //         dd($value);
    //     }
    //     return $value;
    // }
}

<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class ActualizarNumFua extends ModelEXT {

    protected $table = 'ActualizarNumFua';

    protected $primaryKey =  null;

    public $incrementing = false;

    protected $fillable = [
        'idCuentaAtencion',
        'FuaDisa',
        'FuaLote',
        'FuaNumero',
        'FuaDisaNuevo',
        'FuaLoteNuevo',
        'FuaNumeroNuevo',
    ];

    protected $casts = [
        'idCuentaAtencion' => 'idCuentaAtencion'
    ];
}

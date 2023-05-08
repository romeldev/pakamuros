<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class FuaAtencionPrest extends ModelEXT {

    protected $table = 'SisFuaAtencionPREST';

    protected $primaryKey =  null;

    public $incrementing = false;

    protected $fillable = [
        'idCuentaAtencion',
        'FuaCodigoPrestacion',
    ];

    protected $casts = [
        'idCuentaAtencion' => 'integer',
        'FuaCodigoPrestacion' => 'integer',
    ];
}

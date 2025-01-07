<?php

namespace Modules\SISPRO\Models;

use App\SIGH\Models\Common\ModelEXT;

class GeneradorDesk extends ModelEXT {

    protected $table = 'SisFua';

    protected $primaryKey =  null;

    public $incrementing = false;

    protected $fillable = [
        'FuaDisa',
        'FuaLote',
        'FuaNumeroInicial',
        'FuaNumeroFinal',
        'FuaUltimoGenerado',
    ];

    protected $casts = [

    ];
}

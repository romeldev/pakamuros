<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class FuaAtencionRn extends ModelEXT {

    protected $table = 'SisFuaAtencionRN';

    protected $primaryKey =  null;

    public $incrementing = false;

    protected $fillable = [
        'idCuentaAtencion',
        'FuaDocIdentidad',
    ];

    protected $casts = [
        'idCuentaAtencion' => 'integer',
        'FuaDocIdentidad' => 'integer',
    ];
}

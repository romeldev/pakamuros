<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class FuaAtencionTrama extends ModelEXT {

    protected $table = 'SisFuaEstadosTrama';

    protected $primaryKey =  'Id';

    protected $fillable = [
        'Tabla',
        'Campo',
        'Estado',
        'CampoCondicion',
        'Valor',
        'Obligatorio',
        'Formato',
        'Observaciones',
        'Orden',
    ];

    protected $casts = [
        'Id' => 'integer',
        'Estado' => 'integer',
        'Orden' => 'integer',
    ];
}

<?php

namespace Modules\Programas\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;

class TmpData extends ModelBase {

    protected $table = 'tmp_data';

    protected $primaryKey = 'IdRegistro';

    public $timestamps = false;

    protected $fillable = [
        'IdRegistro',
        'Contenido',
    ];

    protected $casts = [
        // 'Contenido' => 'string',
    ];
}

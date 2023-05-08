<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class GeneradorNroCuentaAtencionFUA extends ModelEXT {

    protected $table = 'GeneradorNroCuentaAtencionFUA';

    protected $primaryKey =  null;

    public $incrementing = false;

    protected $fillable = [
        'IdNumerador',
        'NroCuentaAtencionFUA',
        'Estado',
    ];

    protected $casts = [

    ];
}

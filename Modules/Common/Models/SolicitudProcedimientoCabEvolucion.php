<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class SolicitudProcedimientoCabEvolucion extends ModelSIGH {

    protected $table = 'SolicitudProcedimientoCabEvolucion';
    protected $primaryKey = 'IdEvolucion';

    protected $fillable = [
        'Descripcion',
    ];
}

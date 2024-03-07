<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class SolicitudProcedimientoCabEstado extends ModelSIGH {

    protected $table = 'SolicitudProcedimientoCabEstados';
    protected $primaryKey = 'IdEstado';

    protected $fillable = [
        'Descripcion',
    ];
}

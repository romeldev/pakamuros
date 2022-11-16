<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class TipoEmpleado extends ModelSIGH {

    protected $table = 'TiposEmpleado';

    protected $primaryKey = 'IdTipoEmpleado';

    protected $fillable = [
        'Descripcion',
        'TipoEmpleadoHIS',
        'EsProgramado',
        'TipoEmpleadoSIS',
        'EsColegiatura',
        'tipoEmpleadoSEM',
    ];

}

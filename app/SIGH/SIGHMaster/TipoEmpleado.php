<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
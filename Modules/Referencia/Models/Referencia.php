<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class Evolucion extends ModelBase {

    protected $table = 'ref_referencias';

    protected $primaryKey = 'IdReferencia';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdEmpleado',
        'IdServicio',
        'SecuenciaEstancia',
        'Fecha',
        'Subjetivo',
        'Objetivo',
        'Evaluacion',
    ];
}


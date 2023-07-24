<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class SOPProgramacion extends ModelBase
{
    protected $table = 'cqx_sop_programaciones';

    protected $fillable = [
        "orden",
        "paciente_id",
        "hc",
        "edad",
        "tipo_edad_id",
    ];

    public $casts = [
        'orden'             => 'integer',
        'paciente_id'       => 'integer',
        'hc'                => 'integer',
        'edad'              => 'integer',
        'tipo_edad_id'      => 'integer',
    ];
}

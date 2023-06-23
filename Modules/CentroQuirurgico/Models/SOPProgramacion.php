<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class SOPProgramacion extends ModelBase
{
    protected $table = 'cqx_sop_programaciones';

    protected $fillable = [
        "sala",
        "cab_id",
        "solicitud_id",
        "estado_id",
        "turno_id",
        "orden",
        "paciente_id",
        "hc",
        "atencion_id",
        "cuenta_id",
        "edad",
        "tipo_edad_id",
        "tiempo",
    ];

    public $casts = [
        "sala"          => "integer",
        "cab_id"        => "integer",
        "solicitud_id"  => "integer",
        "estado_id"     => "integer",
        "turno_id"      => "integer",
        "orden"         => "integer",
        "paciente_id"   => "integer",
        "hc"            => "integer",
        "atencion_id"   => "integer",
        "cuenta_id"     => "integer",
        "edad"          => "integer",
        "tipo_edad_id"  => "integer",
    ];
}

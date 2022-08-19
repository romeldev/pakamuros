<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class HospOrden extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = "hosp_ordenes";

    protected $fillable = [
        "especialista_id",
        "paciente_id",
        "servicio_id",
        "atencion_id",
        "fecha_hospitalizacion",
        "hora_hospitalizacion",
        "fecha_estimada_qx",
        "apoderado",
        "telefono_apoderado",
        "observacion"
    ];
    protected $casts = [
        'fecha_hospitalizacion' => 'date:Y-m-d',
        'fecha_estimada_qx' => 'date:Y-m-d',
        'hora_hospitalizacion' => 'time:H:i:s',
    ];
}

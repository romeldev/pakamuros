<?php

namespace Modules\Soporte\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $table = 'so_solicitud';


    protected $fillable = [
        'empleado_id',
        'estado_id',
        'motivo_id',
        'paciente_id',
        'paciente_hc',
        'servicio_id',
        'tipo_justificacion_id',
        'justificacion',
        'description'
    ];
}

<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class PrescripcionControlCal extends Model
{
    protected $dateFormat = 'd-m-Y H:i:s';
    const CREATED_AT = 'fecha_calculo';
    const UPDATED_AT = null;
    protected $table = 'ox_prescripcion_control_cal';
    public $incrementing = true;
    protected $dates = ['fecha_inicial', 'fecha_final', 'fecha_calculo'];
    protected $fillable = [
        'id',
        'id_atencion',
        'id_empleado',
        'id_prescripcion',
        'cantidad_unidad',
        'lote',
        'cantidad_total',
        'fecha_inicial',
        'hora_inicial',
        'fecha_final',
        'hora_final'
    ];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'fecha_inicial'    => 'datetime:d-m-Y',
        'fecha_final'      => 'datetime:d-m-Y',
        'fecha_calculo'    => 'datetime:d-m-Y H:i',
        'hora_inicial'     => 'datetime:h:i A',
        'hora_final'       => 'datetime:h:i A',
    ];

}

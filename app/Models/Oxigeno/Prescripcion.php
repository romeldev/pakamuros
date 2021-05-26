<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class Prescripcion extends Model
{
    protected $table = 'ox_prescripciones';
    public $timestamps = false;
    public $incrementing = true;
    protected $dates = ['fecha_apertura', 'fecha_cierre'];
    protected $fillable = [
        'id',
        'id_empleado_apertura',
        'id_empleado_cierre',
        'id_paciente',
        'id_atencion',
        'lote',
        'cantidad',
        'fecha_apertura',
        'hora_apertura',
        'fecha_cierre',
        'hora_cierre',
        'estado',
    ];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'fecha_apertura' => 'datetime:d-m-Y',
        'fecha_cierre' => 'datetime:d-m-Y',
        'hora_apertura' => 'datetime:h:i A',
        'hora_cierre' => 'datetime:h:i A',
    ];
}

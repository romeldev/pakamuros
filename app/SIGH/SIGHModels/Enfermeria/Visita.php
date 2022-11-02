<?php

namespace App\SIGH\SIGHModels\Enfermeria;

use App\Models\ModelSIGH;
use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\Empleado;
use App\SIGH\SIGHCommon\Servicio;

class Visita extends ModelSIGH {

    protected $table = 'Enfermeria_Visitas';

    protected $primaryKey = 'IdVisita';

    protected $fillable = [
        'IdCuentaAtencion',
        'FechaHoraVisita',
        'IdServicio',
        'Observaciones',
        'IdCama',
        'IdEmpleadoEnfermera',
        'IngresoValorizacion',
    ];

    protected $casts = [
        'FechaHoraVisita' => 'datetime',
        'IdServicio' => 'integer',
        'IdCama' => 'integer',
        'IdEmpleadoEnfermera' => 'integer',
        'IngresoValorizacion' => 'boolean',
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio');
    }

    public function cama()
    {
        return $this->belongsTo(Cama::class, 'IdCama', 'IdCama');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleadoEnfermera', 'IdEmpleado');
    }
}

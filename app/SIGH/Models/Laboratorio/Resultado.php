<?php

namespace App\SIGH\Models\Laboratorio;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Empleado;

class Resultado extends ModelSIGH {

    protected $table = 'LabResultado';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'idAnalisis',   //PK
        'idOrden',      //PK
        'resultadoAnalisis',
        'realizaAnalisis',
        'observacionResultado',
        'idUsuario',
        'fecha',
    ];

    protected $casts = [
        'idAnalisis' => 'integer',
        'idOrden' => 'integer',
        'idUsuario' => 'integer',
        'fecha' => 'datetime',
    ];

    public function getMuestraResultadoAttribute()
    {
        $parts = explode("\\", $this->resultadoAnalisis);

        $muestra = [
            'Fecha' => $parts[0]?? null,
            'Antecedentes' => $parts[1]?? null,
            'Historia' => $parts[2]?? null,
            'Muestra' => $parts[3]?? null,
        ];

        $resultado = [
            'Fecha' => $parts[4]?? null,
            'DescripcionMacroscopica' => $parts[5]?? null,
            'DescripcionMicroscopica' => $parts[6]?? null,
            'Diagnostico' => $parts[7]?? null,
            'Observacion' => $parts[8]?? null,
        ];

        return [
            'Muestra' => $muestra,
            'Resultado' => $resultado,
        ];
    }

    public function empleadoRealizaAnalisis()
    {
        return $this->belongsTo(Empleado::class, 'realizaAnalisis', 'IdEmpleado');
    }

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'idUsuario', 'IdEmpleado');
    }
}

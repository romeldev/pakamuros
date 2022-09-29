<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class Medico extends ModelSIGH {

    protected $table = 'Medicos';
    protected $primaryKey = 'IdMedico';

    protected $fillable = [
        'Colegiatura',
        'IdEmpleado',
        'LoteHIS',
        'idColegioHIS',
        'rne',
        'egresado',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado');
    }
}
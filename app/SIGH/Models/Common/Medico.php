<?php

namespace App\SIGH\Models\Common;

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

    protected $casts = [
        'IdEmpleado' => 'integer',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }

    public function medicoEspecialidades()
    {
        return $this->hasMany(MedicoEspecialidad::class, 'IdMedico', 'IdMedico');
    }
}

<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;


class Medicos extends ModelSISRRHH
{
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
        'egresado' => 'boolean',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleados::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }
}

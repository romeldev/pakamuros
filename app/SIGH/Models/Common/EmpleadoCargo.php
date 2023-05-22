<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\Cargo;

class EmpleadoCargo extends ModelSIGH {

    protected $table = 'EmpleadosCargos';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'idEmpleado',
        'idCargo',
    ];

    public function cargo()
    {
        return $this->hasOne(Cargo::class, 'idTipoCargo', 'idCargo');
    }
}

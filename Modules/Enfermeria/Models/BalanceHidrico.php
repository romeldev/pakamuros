<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Servicio;

class BalanceHidricoParametro extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'EnfBalanceHidrico';

    protected $primaryKey = 'IdBalanceHidrico';

    public $timestamps = false;
    

    protected $fillable = [
        'IdAtencion',
        'IdEstanciaHospitalaria',
        'IdUsuarioApertura',
        'IdUsuarioCierre',
        'FechaApertura',
        'FechaCierre',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEstanciaHospitalaria' => 'integer',
        'IdUsuarioApertura' => 'integer',
        'IdUsuarioCierre' => 'integer',
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
    ];

}


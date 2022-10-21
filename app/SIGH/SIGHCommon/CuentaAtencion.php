<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\Services\Procedure;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CuentaAtencion extends ModelSIGH {

    protected $table = 'FacturacionCuentasAtencion';
    protected $primaryKey = 'IdCuentaAtencion';

    protected $fillable = [
        'TotalPorPagar',
        'IdEstado',
        'TotalPagado',
        'TotalAsegurado',
        'TotalExonerado',
        'HoraCierre',
        'FechaCierre',
        'HoraApertura',
        'FechaApertura',
        'IdPaciente',
        'IdCuentaAtencion',
        'FechaCreacion',
    ];

    protected $casts = [
        'FechaApertura' => 'date',
        'FechaCreacion' => 'datetime',
    ];


    public function orderServicioAdmisionEmergencia()
    {
        return $this->hasOne(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion')
            ->where('IdPuntoCarga', 10)
            ->withDefault(['IdPuntoCarga' => 10]);
    }
}
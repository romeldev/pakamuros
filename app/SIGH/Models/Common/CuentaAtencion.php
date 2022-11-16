<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;
use App\SIGH\SIGHModels\Maestra\EstadoCuenta;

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
        'FechaCreacion',
    ];

    protected $casts = [
        'IdEstado' => 'integer',
        'IdPaciente' => 'integer',
        'FechaApertura' => 'date',
        'FechaCierre' => 'date',
        'FechaCreacion' => 'datetime',
    ];

    public function estado()
    {
        return $this->belongsTo(EstadoCuenta::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function orderServicioAdmisionEmergencia()
    {
        return $this->hasOne(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion')
            ->where('IdPuntoCarga', 10)
            ->withDefault(['IdPuntoCarga' => 10]);
    }
}

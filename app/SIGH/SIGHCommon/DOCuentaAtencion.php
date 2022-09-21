<?php

namespace App\SIGH\SIGHCommon;

class DOCuentaAtencion extends ModelSIGH {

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
}
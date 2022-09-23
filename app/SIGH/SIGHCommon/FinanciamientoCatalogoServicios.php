<?php

namespace App\SIGH\SIGHCommon;


//TODO no existe tabla
class FinanciamientoCatalogoServicios extends ModelSIGH {

    protected $table = 'FinanciamientoCatalogoServicios';
    protected $primaryKey = 'IdCama';

    protected $fillable = [
        'IdCama',
        'Codigo',
        'IdServicioPropietario',
        'IdServicioUbicacionActual',
        'IdTiposCama',
        'IdCondicionOcupacion',
        'IdEstadoCama',
        'IdPaciente',
        'X',
        'Y',
    ];

    public static function ActualizarIdPaciente()
    {
        dd('Cama.php ActualizarIdPaciente');
    }
}
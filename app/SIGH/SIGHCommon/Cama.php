<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class Cama extends ModelSIGH {

    protected $table = 'camas';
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
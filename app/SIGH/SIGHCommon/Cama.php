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


    public static function ActualizarIdPaciente($IdPaciente, $IdCama=null) {
        Cama::where('IdPaciente', $IdPaciente)->update('IdPaciente', null);
        if($IdCama) {
            Cama::find('IdCama', $IdCama)->update('IdPaciente', $IdPaciente);
        }
    }
}
<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

//TODO no existe tabla
class FinanciamientoCatalogoServicio extends ModelSIGH {

    protected $table = 'FinanciamientoCatalogoServicio';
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
<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class AtencionHijoMadre extends ModelSIGH {

    protected $table = 'AtencionesHijoMadre';
    protected $primaryKey = 'idAtencion';

    protected $fillable = [
        'idAtencion',
        'idAtencionMadre',
    ];

    public static function ActualizarIdPaciente()
    {
        dd('Cama.php ActualizarIdPaciente');
    }
}
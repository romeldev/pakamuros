<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;
use function App\SIGH\SIGHCommon\dd;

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

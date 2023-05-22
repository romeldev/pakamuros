<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use function App\SIGH\SIGHCommon\dd;

class AtencionHijoMadre extends ModelSIGH {

    protected $table = 'AtencionesHijoMadre';

    // protected $primaryKey = 'idAtencion';
    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'idAtencion',
        'idAtencionMadre',
    ];

    public static function ActualizarIdPaciente()
    {
        dd('Cama.php ActualizarIdPaciente');
    }
}

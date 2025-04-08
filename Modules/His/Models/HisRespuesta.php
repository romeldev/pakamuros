<?php

namespace Modules\His\Models;

use App\Models\ModelBase;

class HisRespuesta extends ModelBase
{
    protected $table = 'HisRespuesta';
    //protected $primaryKey   = "Id";
    public $timestamps      = false;

    CONST REGISTRADO    = 'R';
    CONST ELIMINADO     = 'E';
    CONST MODIFICADO    = 'M';

    protected $fillable = [
        "IdHis",
        "Trama",
        "Respuesta",
        "Accion",
        "IdEmpleado",
        "Fecha"
    ];



    public $casts = [
        'Fecha'  => 'datetime',
        'IdEmpleado' => 'integer',
    ];

}

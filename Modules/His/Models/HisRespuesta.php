<?php

namespace Modules\His\Models;

use App\Models\ModelBase;

class HisRespuesta extends ModelBase
{
    protected $table = 'HisRespuesta';
    //protected $primaryKey   = "Id";
    public $timestamps      = false;

    const ACCION_NUEVO = '1';
    const ACCION_ACTUALIZAR = '2';
    const ACCCION_ANULAR = '3';
    
    const ACCION_ELIMINAR = '4';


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

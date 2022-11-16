<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;

class FacturacionServicioFinanciamiento extends ModelSIGH {
    use \Awobaz\Compoships\Compoships;

    protected $table = 'FacturacionServicioFinanciamientos';

    protected $primaryKey = null; //tiene llave compuesta no usar find()

    public $incrementing = false;

    protected $fillable = [
        'idOrden',              //PK
        'idProducto',           //PK
        'IdTipoFinanciamiento', //PK
        'idFuenteFinanciamiento',
        'CantidadFinanciada',
        'PrecioFinanciado',
        'TotalFinanciado',
        'FechaAutoriza',
        'IdUsuarioAutoriza',
        'idEstadoFacturacion',
    ];

    protected $casts = [
        'FechaAutoriza' => 'datetime',
    ];
}

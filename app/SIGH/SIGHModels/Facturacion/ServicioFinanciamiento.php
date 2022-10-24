<?php

namespace App\SIGH\SIGHModels\Facturacion;

use App\Models\ModelSIGH;

class ServicioFinanciamiento extends ModelSIGH {

    protected $table = 'FacturacionServicioFinanciamientos';

    protected $primaryKey = null;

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
        'idOrden' => 'ingeter',
        'idProducto' => 'ingeter',
        'IdTipoFinanciamiento' => 'ingeter',
        'idFuenteFinanciamiento' => 'ingeter',
        'IdUsuarioAutoriza' => 'ingeter',
        'idEstadoFacturacion' => 'ingeter',
    ];
}

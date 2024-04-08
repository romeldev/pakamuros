<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;

class FacturacionServiciosDevoluciones extends ModelSIGH
{
    use Compoships, HasCompositePrimaryKey;
    protected $table        = "FacturacionServicioDevoluciones";
    public $incrementing    = false;
    protected $primaryKey   = ['idOrden', 'idProducto'];

    protected $fillable = [
        'idOrden',
        'idProducto',
        'CantidadAdevolver',
        'IdComprobantePago',
        'IdEstadoDevolucion',
        'FechaAutoriza',
        'IdUsuarioAutoriza',
    ];

    protected $casts = [
        'idOrden' => 'integer',
        'idProducto' => 'integer',
        'CantidadAdevolver' => 'integer',
        'IdComprobantePago' => 'integer',
        'IdEstadoDevolucion' => 'integer',
        'FechaAutoriza' => 'datetime',
        'IdUsuarioAutoriza' => 'integer',
    ];

}

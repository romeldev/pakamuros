<?php

namespace App\SIGH\SIGHModels\Facturacion;

use App\Models\ModelSIGH;

class ServicioDespacho extends ModelSIGH {

    protected $table = 'FacturacionServicioDespacho';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'idOrden', //PK
        'IdProducto',//PK
        'Cantidad',
        'Precio',
        'Total',
        'labConfHIS',
        'GrupoHIS',
        'SubGrupoHIS',
        'idReceta',
        'idDiagnostico',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
        'idOrden' => 'integer',
        'IdProducto' => 'integer',
        'idReceta' => 'integer',
        'idDiagnostico' => 'integer',
    ];
}
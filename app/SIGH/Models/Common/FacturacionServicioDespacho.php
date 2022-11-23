<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class FacturacionServicioDespacho extends ModelSIGH {

    protected $table = 'FacturacionServicioDespacho';
    protected $primaryKey = 'id'; //tiene llave compuesta no usar find()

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
    ];
}

<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class FactOrdenServicioPago extends ModelSIGH {

    protected $table = 'FactOrdenServicioPagos';

    protected $primaryKey = 'idOrdenPago';

    protected $fillable = [
        'idComprobantePago',
        'idOrden',
        'ImporteExonerado',
        'FechaCreacion',
        'IdUsuario',
        'IdEstadoFacturacion',
        'idUsuarioExonera',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
        'idComprobantePago' => 'integer',
        'idOrden' => 'integer',
        'IdUsuario' => 'integer',
        'IdEstadoFacturacion' => 'integer',
        'idUsuarioExonera' => 'integer',
    ];

}

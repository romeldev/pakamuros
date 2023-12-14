<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class EstadoFacturacion extends ModelSIGH {

    protected $table = 'EstadosFacturacion';

    protected $primaryKey = 'IdEstadoFacturacion';

    const ATENDIDO = 1;

    protected $fillable = [
        'Descripcion'
    ];

    protected $casts = [
    ];
}

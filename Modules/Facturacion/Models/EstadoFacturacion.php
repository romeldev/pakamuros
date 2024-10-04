<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class EstadoFacturacion extends ModelSIGH {

    protected $table = 'EstadosFacturacion';

    protected $primaryKey = 'IdEstadoFacturacion';

    const ATENDIDO = 1;

    const PAGADO = 4;

    const ANULADO = 9;
    protected $fillable = [
        'Descripcion',
        'Color',
    ];

    protected $casts = [
    ];
}

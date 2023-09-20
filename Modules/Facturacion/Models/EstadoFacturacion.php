<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class EstadoFacturacion extends ModelSIGH {

    protected $table = 'EstadosFacturacion';

    protected $primaryKey = 'IdEstadoFacturacion';


    protected $fillable = [
        'Descripcion'
    ];

    protected $casts = [
    ];
}

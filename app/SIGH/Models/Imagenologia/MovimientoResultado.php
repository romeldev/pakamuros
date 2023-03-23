<?php

namespace App\SIGH\Models\Imagenologia;

use App\Models\ModelSIGH;

class MovimientoResultado extends ModelSIGH {

    protected $table = 'ImagMovimientoResultados';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'IdMovimiento',
        'IdOrden',
        'IdCuentaAtencion',
        'IdProducto',
        'ResultadoFinal',
        'IdUsuario',
        'Estado',
        'CodigoIMR',
        'IdComprobantePago',
    ];

    protected $casts = [
        'IdMovimiento' => 'integer',
        'IdOrden' => 'integer',
        'IdCuentaAtencion' => 'integer',
        'IdProducto' => 'integer',
        'IdUsuario' => 'integer',
        'Estado' => 'integer',
        'IdComprobantePago' => 'integer',
    ];
}

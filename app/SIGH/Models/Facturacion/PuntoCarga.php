<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Servicio;

class PuntoCarga extends ModelSIGH {

    protected $table = 'FactPuntosCarga';

    protected $primaryKey = 'IdPuntoCarga';

    protected $fillable = [
        'Descripcion',
        'TipoPunto',
        'IdUPS',
        'idServicio',
    ];

    protected $casts = [
        'IdUPS' => 'integer',
        'idServicio' => 'integer',
    ];

    const FARMACIA = 5;

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'idServicio', 'IdServicio');
    }
}

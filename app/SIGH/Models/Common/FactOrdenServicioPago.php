<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;

class FactOrdenServicioPago extends ModelSIGH {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'FactOrdenServicioPagos';

    protected $primaryKey = 'idOrdenPago';

    protected $fillable = [
        'idOrdenPago',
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
    ];

    public function facturacionServicioPagos()
    {
        return $this->hasMany(FacturacionServicioPago::class, 'idOrdenPago', 'idOrdenPago');
    }


}

<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;

class OrdenServicioPago extends ModelSIGH {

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

    public function factPagos()
    {
        return $this->hasMany(FacturacionServicioPago::class, 'idOrdenPago', 'idOrdenPago');
    }

    public function facturacionServicioPagos()
    {
        return $this->hasMany(FacturacionServicioPago::class, 'idOrdenPago', 'idOrdenPago');
    }


}

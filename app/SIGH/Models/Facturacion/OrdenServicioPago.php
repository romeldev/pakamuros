<?php

namespace App\SIGH\SIGHModels\Facturacion;

use App\Models\ModelSIGH;

class OrdenServicioPago extends ModelSIGH {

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
        'idOrdenPago' => 'integer',
        'idComprobantePago' => 'integer',
        'idOrden' => 'integer',
        'IdUsuario' => 'integer',
        'IdEstadoFacturacion' => 'integer',
        'idUsuarioExonera' => 'integer',
    ];

    public function servicioPagos()
    {
        return $this->hasMany(ServicioPago::class, 'idOrdenPago', 'idOrdenPago');
    }


}
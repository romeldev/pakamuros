<?php

namespace Modules\Facturacion\Models;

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

    public function serviciosPago()
    {
        return $this->hasMany(ServicioPago::class, 'idOrdenPago', 'idOrdenPago');
    }

    public function OrdenServicio(){
        return $this->belongsTo(OrdenServicio::class, 'idOrden', 'idOrden');
    }

    public function estadoFacturacion()
    {
        return $this->belongsTo(EstadoFacturacion::class, 'IdEstadoFacturacion', 'IdEstadoFacturacion')->withDefault();
    }
}

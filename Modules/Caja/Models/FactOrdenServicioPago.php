<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class FactOrdenServicioPago extends ModelSIGH {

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
        'idComprobantePago' => 'integer',
        'idOrden' => 'integer',
        'IdUsuario' => 'integer',
        'IdEstadoFacturacion' => 'integer',
        'idUsuarioExonera' => 'integer',
        'ImporteExonerado' => 'float',
    ];

    public function getTotalPagarAttribute() {
        return $this->pagos->sum('Total');
    }

    public function pagos()
    {
        return $this->hasMany(FactServicioPago::class, 'idOrdenPago', 'idOrdenPago');
    }

    public function ordenSrv(){
        return $this->belongsTo(FactOrdenServicio::class, 'idOrden', 'IdOrden')->withDefault();
    }

    public function comprobantePago(){
        return $this->belongsTo(CajaComprobantePago::class, 'idComprobantePago', 'IdComprobantePago')->withDefault();
    }

}

<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;

class ServicioPago extends ModelSIGH {

    protected $table = 'FacturacionServicioPagos';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'idOrdenPago',  //PK
        'idProducto',   //PK
        'Cantidad',
        'Precio',
        'Total',
    ];

    protected $casts = [
        'idOrdenPago' => 'integer',
        'idProducto' => 'integer',
    ];

    public function ordenServicioPago()
    {
        return $this->belongsTo(OrdenServicioPago::class, 'idOrdenPago', 'idOrdenPago');
    }


}

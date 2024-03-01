<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;

class ServicioPago extends ModelSIGH {

    use HasCompositePrimaryKey;

    protected $table = 'FacturacionServicioPagos';

    protected $primaryKey = ['idOrdenPago', 'idProducto'];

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
        'Cantidad' => 'integer',
        'Precio' => 'float',
        'Total' => 'float',
    ];

    public function ordenServicioPago()
    {
        return $this->belongsTo(OrdenServicioPago::class, 'idOrdenPago', 'idOrdenPago');
    }

    public function item()
    {
        return $this->belongsTo(CatalogoServicio::class, 'idProducto', 'IdProducto');
    }


}

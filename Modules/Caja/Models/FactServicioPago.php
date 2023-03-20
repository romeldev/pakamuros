<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoServicio;

class FactServicioPago extends ModelSIGH {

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
        'Cantidad' => 'integer',
        'Precio' => 'float',
        'Total' => 'float',
    ];

    public function servicio(){
        return $this->belongsTo(CatalogoServicio::class, 'idProducto', 'IdProducto');
    }

}

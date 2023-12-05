<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class FarmPreVentaDetalle extends ModelSIGH {

    protected $table = 'farmPreVentaDetalle';
    protected $primaryKey = 'idPreventa';
    public $incrementing = false;

    protected $fillable = [
        'idPreventa',  //PK
        'idProducto',   //PK
        'item',
        'Cantidad',
        'Precio',
        'Importe',
    ];

    protected $casts = [
        'idPreventa' => 'integer',
        'idProducto' => 'integer',
        'item' => 'integer',
        'Cantidad' => 'integer',
        'Precio' => 'float',
        'Importe' => 'float',
    ];

    public function bien(){
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }

}

<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\Traits\HasCompositePrimaryKey;

class FarmPreVentaDetalle extends ModelSIGH
{
    use HasCompositePrimaryKey;
    protected $table = 'farmPreVentaDetalle';
    protected $primaryKey = ['idPreventa', 'idProducto'];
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

    public function bien()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }
}

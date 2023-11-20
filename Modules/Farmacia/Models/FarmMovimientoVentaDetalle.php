<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Awobaz\Compoships\Compoships;

class FarmMovimientoVentaDetalle extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmMovimientoVentasDetalle";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = null;

    protected $fillable = [
        'MovNumero',
        'MovTipo',
        'idProducto',
        'cantidad',
        'precio',
        'total'
    ];

    public function bien(){
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }
}

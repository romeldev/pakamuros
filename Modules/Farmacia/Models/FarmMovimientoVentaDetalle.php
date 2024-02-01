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

    protected $casts = [
        'MovNumero' => 'integer',
        'MovTipo' => 'string',
        'idProducto' => 'integer',
        'cantidad' => 'integer',
        'precio' => 'float',
        'total' => 'float',
    ];

    public function bien(){
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }

    public function movimiento(){
        return $this->belongsTo(FarmMovimiento::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }

    public function venta(){
        return $this->belongsTo(FarmMovimientoVenta::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }
}

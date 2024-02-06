<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Awobaz\Compoships\Compoships;
use Modules\Caja\Models\FactBienPago;
use Modules\Caja\Models\FactOrdenBien;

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

    public function bien()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }

    public function movimiento()
    {
        return $this->belongsTo(FarmMovimiento::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }

    public function venta()
    {
        return $this->belongsTo(FarmMovimientoVenta::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

    public function devoluciones()
    {
        return $this->hasMany(FacturacionBienesDevoluciones::class, ['MovNumero', 'MovTipo', 'idProducto'], ['MovNumero', 'MovTipo', 'idProducto']);
    }

    public function ordenBien(){
        return $this->belongsTo(FactOrdenBien::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }

    public function pagos()
    {
        //IF DONT LOAD THE ORDEN FIRST IT WILL RETURN NULL
        $ordenBien = $this->ordenBien;
        return $this->hasMany(FactBienPago::class, 'IdProducto', 'idProducto')
            ->whereHas('orden', function ($query) use($ordenBien) {
                $query->where('MovNumero', $ordenBien->MovNumero)
                    ->where('MovTipo', $ordenBien->MovTipo);
            });
    }
}

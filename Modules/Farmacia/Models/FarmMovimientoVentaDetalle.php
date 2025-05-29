<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoBienInsumoHosp;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;
use Modules\Caja\Models\FactBienPago;
use Modules\Caja\Models\FactBienPagoView;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Facturacion\Models\FacturacionBienFinanciamiento;

class FarmMovimientoVentaDetalle extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmMovimientoVentasDetalle";
    protected $primaryKey   = "IdMovVentaDetalle";

    protected $fillable = [
        'MovNumero', //pk
        'MovTipo', //pk
        'idProducto', //pk
        'cantidad',
        'precio',
        'total',
        //
        'RegistroSanitario',
        'Lote',
        'FechaVencimiento',
    ];

    protected $casts = [
        'MovNumero' => 'integer',
        'MovTipo' => 'string',
        'idProducto' => 'integer',
        'cantidad' => 'integer',
        'precio' => 'float',
        'total' => 'float',
        'FechaVencimiento' => 'date',
    ];

    public function bien()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }

    public function movimiento()
    {
        return $this->belongsTo(FarmMovimiento::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }
    /*una detalle venta puede tener muchos detalles de movimiento, uno por lote*/
    public function movDetalles()
    {
        return $this->hasMany(FarmMovimientoDetalle::class, ['MovNumero', 'MovTipo', 'idProducto'], ['MovNumero', 'MovTipo', 'idProducto']);
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

    public function devoluciones()
    {
        return $this->hasMany(FacturacionBienesDevoluciones::class, ['MovNumero', 'MovTipo', 'idProducto'], ['MovNumero', 'MovTipo', 'idProducto']);
    }

    public function ordenBien()
    {
        return $this->hasOne(FactOrdenBien::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo'])->withDefault();
    }

    public function ordenBienDetalle()
    {
        return $this->hasOne(FactBienPagoView::class, ['MovNumero', 'MovTipo', 'IdProducto'], ['MovNumero', 'MovTipo', 'idProducto'])->withDefault();
    }

    public function bienesFinanciados()
    {
        return $this->hasMany(FacturacionBienFinanciamiento::class, ['MovNumero', 'MovTipo', 'IdProducto'], ['MovNumero', 'MovTipo', 'idProducto']);
    }

    public function catalogoBienInsumoHosp() // all
    {
        return $this->hasMany( CatalogoBienInsumoHosp::class , 'IdProducto', 'idProducto');
    }
}

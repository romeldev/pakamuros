<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Modules\Facturacion\Models\CatalogoServicio;

class ComprobanteDetalle extends ModelSIGH
{
    protected $table        = "CajaComprobanteDetalles";
    protected $primaryKey   = "IdComprobanteDetalle";
    public $timestamps = true;

    protected $fillable = [
        'IdComprobantePago',
        'Tipo',
        'IdProducto',
        'Cantidad',
        'PrecioUnitario',
        'SubTotal',
        'Descuento',
        'Total',
        'IdUsuarioCreacion',
        'IdTipoFinanciamiento',
        'FechaVencimiento',
        'Lote',
        'RegistroSanitario',
    ];

    protected $casts = [
        'PrecioUnitario' => 'float',
        'SubTotal' => 'float',
        'Descuento' => 'float',
        'Total' => 'float',
        'Cantidad' => 'integer',
        'IdUsuarioCreacion' => 'integer',
        'IdComprobantePago' => 'integer',
        'IdTipoFinanciamiento' => 'integer',
    ];

    public function comprobante()
    {
        return $this->belongsTo(CajaComprobantePago::class, 'IdComprobantePago', 'IdComprobantePago');
    }

    public function bien()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdProducto', 'IdProducto');
    }

    public function servicio()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto');
    }
}

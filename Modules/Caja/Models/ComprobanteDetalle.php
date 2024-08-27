<?php

namespace Modules\Caja\Models;

use App\Models\ModelBase;

class ComprobanteDetalle extends ModelBase
{
    protected $table        = "CajaComprobanteDetalles";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdComprobanteDetalle";

    protected $fillable = [
        'IdComprobantePago',
        'Tipo',
        'IdItem',
        'Cantidad',
        'PrecioUnitario',
        'SubTotal',
        'Descuento',
        'Total',
        'IdUsuarioCreacion',
    ];

    protected $casts = [
        'PrecioUnitario' => 'float',
        'SubTotal' => 'float',
        'Descuento' => 'float',
        'Total' => 'float',
        'Cantidad' => 'integer',
        'IdUsuarioCreacion' => 'integer',
        'IdComprobantePago' => 'integer',
    ];
}

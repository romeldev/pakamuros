<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class ComprobanteDetalleView extends ModelSIGH
{
    protected $table        = "CajaComprobanteDetalleView";
    protected $primaryKey   = "IdComprobanteDetalle";

    protected $casts = [
        'IdComprobanteDetalle' => 'integer',
        'IdComprobantePago' => 'integer',
        'Tipo' => 'string',
        'IdProducto' => 'integer',
        'Cantidad' => 'float',
        'PrecioUnitario' => 'float',
        'SubTotal' => 'float',
        'Descuento' => 'float',
        'Total' => 'float',
        'IdUsuarioCreacion' => 'integer',
        'Nombre' => 'string',
        'Codigo' => 'string',
    ];

    public function getNombreFmtAttribute()
    {
        return $this->Nombre . ' (' . $this->Codigo . ')';
    }

    public function getTipoOrigenAttribute()
    {
        return $this->Tipo == 'B' ? 'FARMACIA' : 'SERVICIO';
    }

    public function comprobante()
    {
        return $this->belongsTo(CajaComprobantePago::class, 'IdComprobantePago', 'IdComprobantePago');
    }
}

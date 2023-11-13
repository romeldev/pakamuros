<?php

namespace Modules\Caja\Models;

use Illuminate\Database\Eloquent\Model;

class GestionCajaProductosView extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "v_gestioncaja_productos";
    public $incrementing    = false;
    public $timestamps      = false;

    protected $fillable     = [
        "Codigo",
        "NombreProducto",
        "Cantidad",
        "PrecioUnitario",
        "SubTotal",
        "TipoOrigen"
    ];

    public function comprobante()
    {
        return $this->belongsTo(CajaComprobantePago::class, 'IdComprobantePago', 'IdComprobantePago');
    }
}

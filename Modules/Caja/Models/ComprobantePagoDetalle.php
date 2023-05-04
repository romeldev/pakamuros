<?php

namespace Modules\Caja\Models;

use Illuminate\Database\Eloquent\Model;

class ComprobantePagoDetalle extends Model
{
    protected $table        = "HGJ_COMPROBANTEPAGO_DETALLES_VIEW";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = null;

    protected $casts = [
        'IdComprobantePago'   => 'integer',
        'IdEstadoComprobante' => 'integer',
        'IdCuentaAtencion'    => 'integer',
        'IdCaja'              => 'integer',
        'IdGestionCaja'       => 'integer',
        'IdTurno'             => 'integer',
        'IdCajero'            => 'integer',
        'IdTipoPago'          => 'integer',
        'IdPaciente'          => 'integer',
        'IdTipoComprobante'   => 'integer',
        'FechaCobranza'       => 'date:Y-m-d H:i:s',
        'Dctos'               => 'float',
        'Exoneraciones'       => 'float',
        'IdProductoSrv'       => 'integer',
        'IdProducto'          => 'integer',
        'Cantidad'            => 'float',
        'PrecioUnitario'      => 'float',
        'Importe'             => 'float',
        'IdOrdenPagoSrv'      => 'integer',
        'IdOrdenSrv'          => 'integer',
        'IdOrden'             => 'integer',
        'IdPreventa'          => 'integer',
    ];
}

<?php

namespace Modules\Caja\Models;

use Illuminate\Database\Eloquent\Model;

class CajaDevoluciones extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "CajaDevoluciones";
    public $incrementing    = true;
    public $timestamps      = false;
    protected $primaryKey   = "IdGestionCaja";
    //protected $dates        = ["fechaDevolucion"];
    protected $fillable = [
        'idComprobantePago',
        'montoDevuelto',
        'montoTotal',
        'fechaDevolucion',
        'idUsuario',
        'motivo',
        'IdGestionCaja',
        'IdEstadoComprobante',
        'notaCreditoNumero',
        'external_id',
    ];
}

<?php

namespace Modules\Caja\Models;

use Illuminate\Database\Eloquent\Model;

class CajaGestion extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "CajaEstadosComprobante";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdGestionCaja";
    protected $dates        = ["FechaApertura", "FechaCierre"];
    protected $fillable = [
        'FechaApertura',
        'EstadoLote',
        'IdCaja',
        'IdTurno',
        'FechaCierre',
        'TotalCobrado',
        'IdCajero'
    ];
}

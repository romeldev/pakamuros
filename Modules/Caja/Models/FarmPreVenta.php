<?php

namespace Modules\Caja\Models;

use Illuminate\Database\Eloquent\Model;
use Awobaz\Compoships\Compoships;

class FarmPreVenta extends Model
{
    use Compoships;
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "farmPreVenta";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "idPreventa";

    protected $casts = [
        'idPreventa' => 'integer',
        'idAlmacen' => 'integer',
        'idVendedor' => 'integer',
        'idPaciente' => 'integer',
        'idTipoFinanciamiento' => 'integer',
        'Total' => 'float',
        'idDiagnostico' => 'integer',
        'idTipoReceta' => 'integer',
        'idCuentaAtencion' => 'integer',
        'idPrescriptor' => 'integer',
        'idUsuario' => 'integer',
        'idUsuarioModifica' => 'integer',
        'idEstadoPreventa' => 'integer',
        'FechaHoraPrescribe' => 'dateTime',
        'FechaCreacion' => 'date',
    ];

    public function detalles()
    {
        return $this->hasMany(FarmPreVentaDetalle::class, 'idPreventa', 'idPreventa');
    }
}

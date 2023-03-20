<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Compoships;

class FarmPreVenta extends ModelSIGH
{
    use Compoships;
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

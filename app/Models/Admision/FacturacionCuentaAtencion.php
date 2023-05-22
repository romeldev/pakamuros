<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class FacturacionCuentaAtencion extends Model
{
    /**
     * Indica si el modelo tiene marcas de tiempo.
     *
     * @var bool
     */

    public $timestamps = false;
    protected $table = 'FacturacionCuentasAtencion';
    protected $primaryKey = 'IdCuentaAtencion';
    protected $connection = 'sqlsrv_sigh';

    public function estadosCuenta()
    {
        return $this->belongsTo(EstadoCuenta::class,'IdEstado','IdEstado');
    }
}

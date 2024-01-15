<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;
use App\Models\Atencion;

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

    protected $casts = [
        'IdEstado' => 'integer',
        'IdPaciente' => 'integer',
        'IdUsuarioCrea' => 'integer'
    ];

    public function estadosCuenta()
    {
        return $this->belongsTo(EstadoCuenta::class,'IdEstado','IdEstado');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdCuentaAtencion');
    }
    
}

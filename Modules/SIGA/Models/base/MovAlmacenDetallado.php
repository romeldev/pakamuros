<?php

namespace Modules\SIGA\Models\base;

use Awobaz\Compoships\Compoships;
use App\Traits\HasCompositePrimaryKey;
use Illuminate\Database\Eloquent\Model;

class MovAlmacenDetallado extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_DETALLE_MOVIM_ALMACEN';
    protected $primaryKey   = ['sec_ejec', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO', 'SECUENCIA', 'SEC_DETALLE'];

    public function movimiento()
    {
        return $this->belongsTo(
            MovAlmacen::class,
            ['SEC_EJEC', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO'],
            ['SEC_EJEC', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO'],
        );
    }
}

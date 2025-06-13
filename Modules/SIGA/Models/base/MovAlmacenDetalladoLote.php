<?php

namespace Modules\SIGA\Models\base;

use Awobaz\Compoships\Compoships;
use App\Traits\HasCompositePrimaryKey;
use Illuminate\Database\Eloquent\Model;

class MovAlmacenDetalladoLote extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_DETALLE_ALMACEN_LOTES';
    protected $primaryKey   = ['sec_ejec', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO', 'SECUENCIA', 'SEC_DETALLE', 'SEC_LOTE'];

    protected $attributes = [
        'sec_ejec',
        'ANO_EJE',
        'ALMACEN',
        'SEC_ALMACEN',
        'TIPO_MOVIMTO',
        'TIPO_TRANSAC',
        'TIPO_PPTO',
        'NRO_MOVIMTO',
        'SECUENCIA',
        'SEC_DETALLE',
        'SEC_LOTE',
        'NRO_LOTE',
        'FECHA_EXPIRACION',
        'CANT_LOTE',
        'CANT_ATENDIDA',
        'FECHA_REG',
        'CUSER_ID',
        'EQUIPO_REG',
        'ESTADO_RECEP_ALM',
        'FECHA_EST_RECEP',
        'FECHA_GENERA_EA',
        'NRO_MOVIMTO_DEST',
        'FECHA_PENALIDAD',
    ];

    public function movimiento()
    {
        return $this->belongsTo(
            MovAlmacen::class,
            ['sec_ejec', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO'],
            ['SEC_EJEC', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO'],
        );
    }

    public function cabecera()
    {
        return $this->belongsTo(
            MovAlmacen::class,
            ['sec_ejec', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO', 'SECUENCIA', 'SEC_DETALLE'],
            ['SEC_EJEC', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO', 'SECUENCIA', 'SEC_DETALLE'],
        );
    }
}

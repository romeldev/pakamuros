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
        'SEC_ITEM',
        'CENTRO_COSTO',
        'TIPO_BIEN',
        'GRUPO_BIEN',
        'CLASE_BIEN',
        'FAMILIA_BIEN',
        'ITEM_BIEN',
        'MARCA',
        'CLASIFICADOR',
        'MAYOR',
        'SUB_CTA',
        'OPERACION',
        'ACTIVO_FIJO',
        'TIPO_ACTIVO',
        'FECHA_ENTRADA',
        'CANT_ADQUIRIDO',
        'MEDIDA_ADQUIS',
        'CANT_RECIBIDO',
        'CANT_ARTICULO',
        'UNIDAD_MEDIDA',
        'CANT_DEVUELTA',
        'PRECIO_UNIT',
        'PRECIO_MONEDA',
        'MONEDA',
        'VALOR_TOTAL',
        'FECHA_MOVIMTO',
        'INDI_RECIBIDO',
        'PRECIO_PROMED',
        'TIPO_DESTINO',
        'MODAL_DESTINO',
        'FLAG_DESTINO',
        'MES_PROCESO',
        'CANT_ATENDIDA',
        'STOCK_ACTUAL',
        'VALOR_ACTUAL',
        'TIPO_MOVIMTO_ORIG',
        'TIPO_TRANSAC_ORIG',
        'TIPO_PPTO_ORIG',
        'NRO_MOVIMTO_ORIG',
        'SECUENCIA_ORIG',
        'SEC_DETALLE_ORIG',
        'FLAG_INTERFASE',
        'FECHA_INTERFASE',
        'FECHA_REG',
        'CUSER_ID',
        'EQUIPO_REG',
        'TIPO_MARCA',
        'NOMBRE_INTERFASE',
        'ANO_PPA',
        'NRO_PPA',
        'FLAG_EXO_IMPTO',
        'FLAG_CREDITO_FISCAL',
        'CONSUMO_INTERFASE',
        'TIPO_USO',
        'ITEM_BIEN_DET',
        'ESTADO_RECEPCION',
        'ID_CLASIFICADOR',
        'especificaciones',
        'SEC_MODELO',
        'ESTADO_RECEP_ALM',
        'FECHA_EST_RECEP',
        'CUSER_EST_RECEP',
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

    public function detalles() {
        return $this->belongsTo(
            MovAlmacenDetalladoLote::class,
            ['sec_ejec', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO', 'SECUENCIA', 'SEC_DETALLE'],
            ['SEC_EJEC', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO', 'SECUENCIA', 'SEC_DETALLE'],
        );
    }
}

<?php

namespace Modules\SIGA\Models\base;

use Awobaz\Compoships\Compoships;
use App\Traits\HasCompositePrimaryKey;
use Illuminate\Database\Eloquent\Model;

class MovAlmacen extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_MOVIM_ALMACEN';
    protected $primaryKey   = ['SEC_EJEC', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO'];


    protected $attributes = [
        'SEC_EJEC',
        'ANO_EJE',
        'ALMACEN',
        'SEC_ALMACEN',
        'TIPO_MOVIMTO',
        'TIPO_TRANSAC',
        'TIPO_PPTO',
        'NRO_MOVIMTO',
        'CODIGO_DESTINO',
        'CENTRO_COSTO',
        'NRO_ENCARGO',
        'SEC_EJEC2',
        'TIPO_BIEN',
        'ANO_ORDEN',
        'NRO_ORDEN',
        'PROC_GUIA',
        'PROVEEDOR',
        'FECHA_ENTRADA',
        'OBSERVACION',
        'NRO_FACTURA',
        'FECHA_FACTURA',
        'INDI_CONFOR',
        'FECHA_MOVIMTO',
        'TIPO_USO',
        'TIPO_DOCUMTO',
        'NRO_GUIA',
        'ESTADO_KARDEX',
        'NOMBRE_PROVEEDOR',
        'ESTADO_ACTIVO',
        'ESTADO_DEVENG',
        'MES_MOVIMTO',
        'TIPO_TAREA',
        'NIVEL_TAREA',
        'CODIGO_TAREA',
        'EXPEDIENTE_SIAF',
        'SECUENCIA_SIAF',
        'TIPO_PROCESO',
        'NRO_MOVIM_ACTIVO',
        'FLAG_ACTIVO',
        'TIPO_ORIGEN',
        'RESPONSABLE',
        'FECHA_REG',
        'CUSER_ID',
        'EQUIPO_REG',
        'SEC_ENCARGO_REQ',
        'FLAG_MOVIMTO',
        'FLAG_ESTRATEGICO',
        'FLAG_DESTINO',
        'CODIGO_DESTINO_PED',
        'CENTRO_COSTO_PED',
        'SEC_EJEC_PED',
        'ESTADO_RECEPCION',
        'SEC_EJEC_TRAN',
        'DOCUM_CONFIRMA',
        'FECHA_CONFIRMA',
        'RESPO_CONFIRMA',
        'GLOSA',
        'FECHA_MOD',
        'CUSER_MOD',
        'EQUIPO_MOD',
        'FLAG_IMP_ARC',
        'TIPO_PERSONA',
        'TIPO_DOC_APROB',
        'DESC_DOC_APROB',
        'TIPO_DOCUMENTO',
        'NRO_DOCUMENTO',
        'FECHA_PENALIDAD',
        'NRO_REQUERIM',
    ];

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('estado', '=', 'A');
    }

    public function almacen()
    {
        return $this->belongsTo(Almacen::class,  ['SEC_EJEC', 'ALMACEN', 'SEC_ALMACEN'], ['sec_ejec', 'ALMACEN', 'SEC_ALMACEN']);
    }

    public function detalles()
    {
        return $this->hasMany(
            MovAlmacenDetallado::class,
            ['sec_ejec', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO'],
            ['SEC_EJEC', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO'],
         );
    }

    public function detallesLote()
    {
        return $this->hasMany(
            MovAlmacenDetalladoLote::class,
            ['sec_ejec', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO'],
            ['SEC_EJEC', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO'],
         );
    }
}

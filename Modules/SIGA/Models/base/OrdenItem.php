<?php

namespace Modules\SIGA\Models\base;

use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasCompositePrimaryKey;

class OrdenItem extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_ORDEN_ITEM';
    protected $primaryKey   = ['ANO_EJE', 'SEC_EJEC', 'NRO_ORDEN', 'TIPO_BIEN', 'TIPO_PPTO', 'SEC_ORDEN', 'SEC_ITEM'];

    protected $casts = [
        'ANO_EJE' => 'integer',
        'SEC_EJEC' => 'integer',
        'NRO_ORDEN' => 'integer',
        'TIPO_BIEN' => 'string',
        'TIPO_PPTO' => 'integer',
        'SEC_ORDEN' => 'integer',
        'SEC_ITEM' => 'integer',
        'GRUPO_BIEN' => 'string',
        'CLASE_BIEN' => 'string',
        'FAMILIA_BIEN' => 'string',
        'ITEM_BIEN' => 'string',
        'CANT_ITEM' => 'float',
        'UNIDAD_MEDIDA' => 'integer',
        'PREC_UNIT_MONEDA' => 'float',
        // 'PREC_UNIT_MONEDA' => 'float',
        'PREC_TOT_MONEDA' => 'float',
        'PREC_TOT_SOLES' => 'float',
        'CANT_RECIBIDA' => 'float',
        'FLAG_RECEP' => 'string',
        'FECHA_RECEP' => 'datetime',
        'MARCA' => 'integer',
        'CODIGO' => 'integer',
        'FECHA_REG' => 'datetime',
        'CUSER_ID' => 'string',
        'EQUIPO_REG' => 'string',
        'ESPECIFICACIONES' => 'string',
        'CANT_MODIF' => 'float',
        'MNTO_SOLES_MODIF' => 'float',
        'TIPO_MARCA' => 'string',
        'PLAZO_ENTREGA' => 'integer',
        'PLAZO_GARANTIA' => 'integer',
        'FLAG_EXO_IMPTO' => 'string',
        'PREC_VENTA_MONEDA' => 'float',
        'PREC_IMPTO_MONEDA' => 'float',
        'PREC_IMPTO_MONEDA' => 'float',
        'PREC_VENTA_SOLES' => 'float',
        'PREC_IMPTO_SOLES' => 'float',
        'FLAG_CREDITO_FISCAL' => 'string',
        'SEC_MODELO' => 'integer',
    ];

    public function bien()
    {
        return $this->belongsTo(
            CatalogoBien::class,
            ['GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN']
        )->DefaultSelect();
    }

    public function servicio()
    {
        return $this->belongsTo(
            CatalogoSrv::class,
            ['GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN']
        )->DefaultSelect();
    }

    public function scopeIsBien($scope)
    {
        return $scope->where('TIPO_BIEN', 'B');
    }

    public function unidadMedida()
    {
        return $this->hasOne(UnidadMedida::class, 'UNIDAD_MEDIDA', 'UNIDAD_MEDIDA');
    }

    public function movAlmacenDetalle()
    {
        return $this->hasOne(
            MovAlmacenDetallado::class,
            ['ANO_EJE', 'sec_ejec', 'TIPO_BIEN', 'TIPO_PPTO', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['ANO_EJE', 'SEC_EJEC', 'TIPO_BIEN', 'TIPO_PPTO', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
        )->withDefault();
    }
}

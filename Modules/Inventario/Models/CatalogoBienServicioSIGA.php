<?php

namespace Modules\Inventario\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;

class CatalogoBienServicioSIGA extends Model
{
    use HasCompositePrimaryKey, Compoships;

    protected $dateFormat   = 'd-m-Y H:i:s';
    const CREATED_AT        = 'FECHA_ALTA';
    const UPDATED_AT        = 'FECHA_ACT';
    protected $connection   = "sqlsrv_siga";
    protected $table        = 'CATALOGO_BIEN_SERV_ORIGINAL';
    protected $primaryKey   = ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'];
    protected $dates        = ["FECHA_COMPRA"];
    public $incrementing    = false;

    # User.php
    public function scopeDefaultSelect($builder)
    {
        $builder->select(
            [
                'TIPO_BIEN',
                'GRUPO_BIEN',
                'CLASE_BIEN',
                'FAMILIA_BIEN',
                'ITEM_BIEN',
                'NOMBRE_ITEM',
                'FLAG_ACTIVO',
                'TIPO_ACTIVO',
                'UNIDAD_ADQUIS',
                'FACTOR_UNIDAD',
                'UNIDAD_MEDIDA',
            ]
        );
    }
    # User.php
    public function scopeWhereIsBien($builder)
    {
        $builder->where('TIPO_BIEN','=','B');
    }
}

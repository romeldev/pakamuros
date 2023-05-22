<?php

namespace Modules\Almacen\Models\SIGA;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasCompositePrimaryKey;
use Illuminate\Database\Eloquent\Builder;
use Awobaz\Compoships\Compoships;
use Illuminate\Support\Facades\DB;

class CatalogoBienServicio extends Model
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

    protected $hidden = [
        'pivot',
    ];

    protected $with = ['unidad_medida'];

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

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('TIPO_BIEN','=','B');
    }

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope('isbien', function (Builder $builder) {
            $builder->where('TIPO_BIEN','=','B');
        });
    }

    public function scopeOrdered($builder)
    {
        $builder->OrderBy('ITEM_BIEN','ASC');
    }

    public function scopeWhereCodigoFlatten($builder, $value)
    {
        $builder->where(DB::raw("CONCAT(GRUPO_BIEN,CLASE_BIEN,FAMILIA_BIEN,ITEM_BIEN)"), $value);
    }

    public function getCodigoFlattenAttribute(){
        return $this->GRUPO_BIEN.$this->CLASE_BIEN.$this->FAMILIA_BIEN.$this->ITEM_BIEN;
    }

    public function grupo()
    {
        return $this->belongsTo('.\GrupoBien', ['tipo_bien', 'grupo_bien'], ['TIPO_BIEN', 'GRUPO_BIEN']);
    }

    public function unidad_medida()
    {
        return $this->hasOne(UnidadMedida::class,'UNIDAD_MEDIDA','UNIDAD_MEDIDA');
    }
}

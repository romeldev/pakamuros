<?php

namespace Modules\Almacen\Models\SIGA;

use App\Traits\HasCompositePrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Awobaz\Compoships\Compoships;

class CentroCosto extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "sqlsrv_siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_CENTRO_COSTO';
    protected $primaryKey   = ['ANO_EJE','SEC_EJEC','CENTRO_COSTO'];
    protected $with = ['all_child_centro_costo'];
   /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope('inJaen', function (Builder $builder) {
            $builder->where('SEC_EJEC', '1047');
        });
    }

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('estado','=','A');
    }

    public function scopeWhereIsNotChild($builder)
    {
        $builder->where('CENTRO_PADRE','=','');
    }

    public function scopeWhereIsChild($builder)
    {
        $builder->where('CENTRO_PADRE','!=','');
    }

    public function scopeWhereNotHaveChild($builder)
    {
        $builder->whereHas('child_centro_costo', function($q){
            $q->havingRaw("count(*) = 0");
        });
    }

    public function scopeDisplaySelect($builder)
    {
        return  $builder->get()->transform(function ($item) {
            return [
                'value' => $item->CENTRO_COSTO,
                'text' => $item->NOMBRE_DEPEND,
            ];
        });
    }

    public function movimiento_almacen()
    {
        return $this->hasMany(MovimientoAlmacen::class, ['ANO_EJE','SEC_EJEC','CENTRO_COSTO'], ['ANO_EJE','SEC_EJEC','CENTRO_COSTO']);
    }
    public function child_centro_costo()
    {
        return $this->hasMany(CentroCosto::class,  'CENTRO_PADRE', 'CENTRO_COSTO');
    }
    public function all_child_centro_costo()
    {
        return $this->child_centro_costo()->with('all_child_centro_costo');
    }
}

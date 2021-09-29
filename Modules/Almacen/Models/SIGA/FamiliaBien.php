<?php

namespace Modules\Almacen\Models\SIGA;

use Awobaz\Compoships\Compoships;
use App\Traits\HasCompositePrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class FamiliaBien extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "sqlsrv_siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'familia_bien_serv';
    protected $primaryKey   = ['tipo_bien', 'grupo_bien','clase_bien','familia_bien'];
    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope('isbien', function (Builder $builder) {
            $builder->where('tipo_bien', '=', 'B');
        });
    }

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('estado','=','A');
    }

    public function scopeOrdered($builder)
    {
        $builder->OrderBy('familia_bien','ASC');
    }
}

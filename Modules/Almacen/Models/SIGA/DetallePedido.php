<?php

namespace Modules\Almacen\Models\SIGA;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Awobaz\Compoships\Compoships;
use App\Traits\HasCompositePrimaryKey;

class DetallePedido extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "sqlsrv_siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_DETALLE_PEDIDOS';
    protected $primaryKey   = ['ANO_EJE', 'sec_ejec', 'TIPO_BIEN', 'TIPO_PEDIDO', 'NRO_PEDIDO', 'SECUENCIA'];
    protected $incrementing = false;

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope('isActivo', function (Builder $builder) {
            $builder->where('ESTADO', '=', 'A');
        });
    }

    public function scopeOrdered($builder)
    {
        $builder->OrderBy('NOMBRE','ASC');
    }
}

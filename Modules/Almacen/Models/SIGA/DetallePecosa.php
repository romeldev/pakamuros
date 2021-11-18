<?php

namespace Modules\Almacen\Models\SIGA;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Awobaz\Compoships\Compoships;
use App\Traits\HasCompositePrimaryKey;

class DetallePecosa extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "sqlsrv_siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_DETALLE_PECOSA';
    protected $primaryKey   = ['ANO_EJE', 'sec_ejec', 'TIPO_BIEN', 'TIPO_PEDIDO', 'NRO_PEDIDO', 'SECUENCIA', 'SEC_ATENCION'];
    protected $with         = ['detalle_pedido'];
    protected $appends      = [];
    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope('sec_ejec', function (Builder $builder) {
            $builder->where('sec_ejec', 1047);
        });
    }


    public function detalle_pedido()
    {
        return $this->belongsTo(
            DetallePedido::class,
            ['ANO_EJE', 'sec_ejec', 'TIPO_BIEN', 'TIPO_PEDIDO', 'NRO_PEDIDO', 'SECUENCIA'],
            ['ANO_EJE', 'sec_ejec', 'TIPO_BIEN', 'TIPO_PEDIDO', 'NRO_PEDIDO', 'SECUENCIA']
        );
    }
}

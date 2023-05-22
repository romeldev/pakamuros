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
    protected $with         = ['bien'];

    public function scopeOrdered($builder)
    {
        $builder->OrderBy('NOMBRE','ASC');
    }

    public function bien()
    {
        return $this->belongsTo(
            CatalogoBienServicio::class,
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN']
        )->DefaultSelect();
    }

    public function pedido()
    {
        return $this->belongsTo(
            Pedido::class,
            ['ANO_EJE', 'sec_ejec', 'TIPO_BIEN', 'TIPO_PEDIDO', 'NRO_PEDIDO'],
            ['ANO_EJE', 'SEC_EJEC', 'TIPO_BIEN', 'TIPO_PEDIDO', 'NRO_PEDIDO']
        );
    }
}

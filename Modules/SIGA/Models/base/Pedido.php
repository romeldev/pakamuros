<?php

namespace Modules\SIGA\Models\base;

use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\HasCompositePrimaryKey;

class Pedido extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_PEDIDOS';
    protected $primaryKey   = ['ANO_EJE', 'SEC_EJEC', 'TIPO_BIEN', 'TIPO_PEDIDO', 'NRO_PEDIDO'];

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('estado', '=', 'A');
    }
    public function scopeDefaultSelect($builder)
    {
        $builder->select(
            [
                'sec_ejec',
                'nombre',
                'lugar',
                'ruc_ejec'
            ]
        );
    }

    public function centroCosto()
    {
        return $this->belongsTo(
            CentroCosto::class,
            ['ANO_EJE', 'SEC_EJEC', 'CENTRO_COSTO'],
            ['ANO_EJE', 'SEC_EJEC', 'CENTRO_COSTO']
        );
    }

    public function detalles()
    {
        return $this->hasMany(
            DetallePedido::class,
            ['ANO_EJE', 'sec_ejec', 'TIPO_BIEN', 'TIPO_PEDIDO', 'NRO_PEDIDO'],
            ['ANO_EJE', 'SEC_EJEC', 'TIPO_BIEN', 'TIPO_PEDIDO', 'NRO_PEDIDO']
        );
    }
}

<?php

namespace Modules\Almacen\Models\SIGA;

use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\HasCompositePrimaryKey;

class Pedido extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "sqlsrv_siga";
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

    public function centro_costo()
    {
        return $this->belongsTo(
            CentroCosto::class,
            ['ANO_EJE', 'SEC_EJEC', 'CENTRO_COSTO'],
            ['ANO_EJE', 'SEC_EJEC', 'CENTRO_COSTO']
        );
    }
}

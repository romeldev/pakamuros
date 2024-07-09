<?php

namespace Modules\SIGA\Models\base;

use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasCompositePrimaryKey;

class OrdenPresupuesto extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_ORDEN_PRESUPUESTO';
    protected $primaryKey   = ['ANO_EJE', 'SEC_EJEC', 'NRO_ORDEN', 'TIPO_BIEN', 'TIPO_PPTO', 'SEC_ORDEN', 'SEC_PPTO'];

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('Estado', 'A');
    }

    public function centroCosto()
    {
        return $this->belongsTo(
            CentroCosto::class,
            ['ANO_EJE', 'SEC_EJEC', 'CENTRO_COSTO'],
            ['ANO_EJE', 'SEC_EJEC', 'CENTRO_COSTO']
        );
    }

    public function items()
    {
        return $this->hasMany(
            OrdenItem::class,
            ['ANO_EJE', 'SEC_EJEC', 'NRO_ORDEN', 'TIPO_BIEN', 'TIPO_PPTO', 'SEC_ORDEN'],
            ['ANO_EJE', 'SEC_EJEC', 'NRO_ORDEN', 'TIPO_BIEN', 'TIPO_PPTO', 'SEC_ORDEN']
        );
    }
}

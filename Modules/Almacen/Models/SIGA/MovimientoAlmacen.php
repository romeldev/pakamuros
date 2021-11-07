<?php

namespace Modules\Almacen\Models\SIGA;

use Awobaz\Compoships\Compoships;
use App\Traits\HasCompositePrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Modules\Almacen\Models\SIGA\Almacen;

class MovimientoAlmacen extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "sqlsrv_siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_MOVIM_ALMACEN';
    protected $primaryKey   = ['SEC_EJEC', 'ANO_EJE', 'ALMACEN', 'SEC_ALMACEN', 'TIPO_MOVIMTO', 'TIPO_TRANSAC', 'TIPO_PPTO', 'NRO_MOVIMTO'];

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('estado','=','A');
    }
    public function almacen()
    {
        return $this->belongsTo(Almacen::class,  ['SEC_EJEC', 'ALMACEN','SEC_ALMACEN'],['sec_ejec', 'ALMACEN','SEC_ALMACEN']);
    }
}

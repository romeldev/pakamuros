<?php

namespace Modules\Almacen\Models\SIGA;

use Awobaz\Compoships\Compoships;
use App\Traits\HasCompositePrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class KardexInventario extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "sqlsrv_siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_KARDEX_INVENTARIO';
    protected $primaryKey   = ['sec_ejec', 'ALMACEN','SEC_ALMACEN'];
    protected $with = ['bien','almacen'];

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('estado','=','A');
    }

    public function bien()
    {
        return $this->belongsTo(
            CatalogoBienServicio::class,
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN']
        );
    }

    public function almacen()
    {
        return $this->belongsTo(Almacen::class,  ['SEC_EJEC', 'ALMACEN','SEC_ALMACEN'],['sec_ejec', 'ALMACEN','SEC_ALMACEN']);
    }
}

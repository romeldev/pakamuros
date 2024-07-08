<?php

namespace Modules\SIGA\Models\base;

use App\Traits\HasCompositePrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Awobaz\Compoships\Compoships;

class Almacen extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'SIG_ALMACEN';
    protected $primaryKey   = ['sec_ejec', 'ALMACEN','SEC_ALMACEN'];
    protected $with = ['unidad_ejecutora'];

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('estado','=','A');
    }

    public function unidadEjecutora()
    {
        return $this->belongsTo(Ejecutora::class,'sec_ejec','sec_ejec')->defaultSelect();
    }
}

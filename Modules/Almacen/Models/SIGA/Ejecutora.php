<?php

namespace Modules\Almacen\Models\SIGA;

use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Ejecutora extends Model
{
    use Compoships;
    protected $connection   = "sqlsrv_siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'ejecutora';
    protected $primaryKey   = 'sec_ejec';

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('estado','=','A');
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
}

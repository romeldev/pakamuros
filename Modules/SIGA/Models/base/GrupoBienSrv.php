<?php

namespace Modules\SIGA\Models\base;

use Awobaz\Compoships\Compoships;
use App\Traits\HasCompositePrimaryKey;
use Illuminate\Database\Eloquent\Model;

class GrupoBienSrv extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $connection   = "siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'grupo_bien_serv';
    protected $primaryKey   = ['tipo_bien', 'grupo_bien'];

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('estado', 'A');
    }
    public function scopeOrdered($builder)
    {
        $builder->OrderBy('grupo_bien', 'ASC');
    }
}

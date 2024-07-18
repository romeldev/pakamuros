<?php

namespace Modules\SIGA\Models\base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class UnidadMedida extends Model
{
    protected $connection   = "siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'unidad_medida';
    protected $primaryKey   = 'UNIDAD_MEDIDA';

    public function scopeOrdered($builder)
    {
        $builder->OrderBy('NOMBRE', 'ASC');
    }

    public function scopeIsActivo($builder)
    {
        $builder->where('ESTADO', '=', 'A');
    }
}

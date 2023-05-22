<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class TipoOcupacion extends Model
{
    public $timestamps = false;
    protected $table = 'TiposOcupacion';
    protected $primaryKey = 'IdTipoOcupacion';
    protected $connection = 'sqlsrv_sigh';

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('descripcion')->get()->transform(function ($item) {
            return [
                'value'  => $item->IdTipoOcupacion,
                'text'   => $item->descripcion
            ];
        });
    }
}

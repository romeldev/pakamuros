<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class TipoEdad extends Model
{
    public $timestamps = false;
    protected $table = 'TiposEdad';
    protected $primaryKey = 'IdTipoEdad';
    protected $connection = 'sqlsrv_sigh';

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdTipoEdad,
                'text'   => $item->Descripcion
            ];
        });
    }
}

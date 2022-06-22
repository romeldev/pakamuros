<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class TipoDocIdentidad extends Model
{
    public $timestamps = false;
    protected $table = 'TiposDocIdentidad';
    protected $primaryKey = 'IdDocIdentidad';
    protected $connection = 'sqlsrv_sigh';

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdDocIdentidad,
                'text'   => $item->Descripcion
            ];
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoSexo extends Model
{
    public $timestamps = false;
    protected $table = 'TiposSexo';
    protected $primaryKey = 'IdTipoSexo';
    protected $connection = 'sqlsrv_sigh';


    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdTipoSexo,
                'text'   => $item->Descripcion
            ];
        });
    }
}

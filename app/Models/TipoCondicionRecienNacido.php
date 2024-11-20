<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoCondicionRecienNacido extends Model
{
    public $timestamps = false;
    protected $table = 'TiposCondicionRecienNacido';
    protected $primaryKey = 'IdCondicionRN';
    protected $connection = 'sqlsrv_sigh';


    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdCondicionRN,
                'text'   => $item->Descripcion
            ];
        });
    }
}

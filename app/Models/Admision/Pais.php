<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class Pais extends Model
{
    public $timestamps = false;
    protected $table = 'Paises';
    protected $primaryKey = 'IdPais';
    protected $connection = 'sqlsrv_sigh';



    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Nombre')->get()->transform(function ($item) {
            return [
                'value'  => $item->IdPais,
                'text'   => $item->Nombre
            ];
        });
    }
}

<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class TipoEstadoCivil extends Model
{
    public $timestamps = false;
    protected $table = 'TiposEstadoCivil';
    protected $primaryKey = 'IdEstadoCivil';
    protected $connection = 'sqlsrv_sigh';

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value'  => $item->IdEstadoCivil,
                'text'   => $item->Descripcion
            ];
        });
    }
}

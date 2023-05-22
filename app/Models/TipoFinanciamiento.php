<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoFinanciamiento extends Model
{
    public $timestamps = false;
    protected $table = 'TiposFinanciamiento';
    protected $primaryKey = 'IdTipoFinanciamiento';
    protected $connection = 'sqlsrv_sigh';

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBY('Descripcion')->get()->transform(function ($item) {
            return [
                'value'           => $item->IdTipoFinanciamiento,
                'text'            => $item->Descripcion,
            ];
        });
    }

    public function scopeIsActivo($builder)
    {
        return $builder->where('activo', 1);
    }
}

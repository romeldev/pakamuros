<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoServicio extends Model
{
    public $timestamps = false;
    protected $table = 'TiposServicio';
    protected $primaryKey = 'IdTipoServicio';
    protected $connection = 'sqlsrv_sigh';

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBY('Descripcion')->get()->transform(function ($item) {
            return [
                'value'           => $item->IdTipoServicio,
                'text'            => $item->Descripcion,
                'color'            => $item->Color,
            ];
        });
    }

    public function scopeOrderByDescripcion($builder)
    {
        return $builder->OrderBy('Descripcion','asc');
    }
}

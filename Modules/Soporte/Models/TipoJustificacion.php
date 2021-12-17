<?php

namespace Modules\Soporte\Models;

use Illuminate\Database\Eloquent\Model;

class TipoJustificacion extends Model
{
    protected $table = 'so_tipos_justificaciones';

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'           => $item->id,
                'text'            => $item->nombre,
            ];
        });
    }
    public function scopeOrderByName($builder)
    {
        return $builder->OrderBy('nombre','asc');
    }
}
